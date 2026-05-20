<?php

namespace App\Services;

use App\DTOs\PaymentRequestDTO;
use App\DTOs\PaymentResponseDTO;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FinansbankPaymentService
{
    protected array $config;

    public function __construct()
    {
        $this->config = config('payment.finansbank');
    }

    public function initiate3DPayment(PaymentRequestDTO $dto): PaymentResponseDTO
    {
        Log::info('Finansbank 3D ödeme başlatılıyor.', [
            'tutar' => $dto->tutar, 
            'kart_no' => substr($dto->kart_no, 0, 6) . '******'
        ]);

        try {
            $orderId = (string) Str::uuid();
            $rnd = microtime();
            $mbrId = "5";
            $txnType = "Auth";
            $installmentCount = "0";

            // Bankanın birebir Hash oluşturma mantığı
            $hashstr = $mbrId . $orderId . $dto->tutar . $this->config['return_url'] . $this->config['return_url'] . $txnType . $installmentCount . $rnd . $this->config['merchant_password'];
            $hash = base64_encode(pack('H*', sha1($hashstr)));

            $htmlForm = $this->generate3DFormHtml($dto, $orderId, $hash, $rnd, $mbrId, $txnType, $installmentCount);

            Log::info('Finansbank 3D yönlendirme formu başarıyla oluşturuldu.', ['orderId' => $orderId]);

            return new PaymentResponseDTO(true, '3D Secure için bankaya yönlendiriliyorsunuz.', $orderId, $htmlForm);

        } catch (\Exception $e) {
            Log::error('Finansbank 3D ödeme başlatma hatası: ' . $e->getMessage());
            return new PaymentResponseDTO(false, 'Ödeme başlatılamadı: ' . $e->getMessage());
        }
    }

    public function verify3DCallback(array $callbackData): PaymentResponseDTO
    {
        Log::info('Finansbank 3D callback alındı.', $callbackData);

        try {
            $orderId = $callbackData['oid'] ?? null;
            $mdStatus = $callbackData['mdStatus'] ?? $callbackData['3DStatus'] ?? '';
            
            if (in_array($mdStatus, ['1', '2', '3', '4'])) {
                $procReturnCode = $callbackData['ProcReturnCode'] ?? '';
                
                if ($procReturnCode === '00') {
                    Log::info('Finansbank 3DPay işlemi başarıyla tamamlandı.', ['orderId' => $orderId]);
                    return new PaymentResponseDTO(true, 'Ödemeniz başarıyla gerçekleşti.', $orderId);
                } else {
                    $errMsg = $callbackData['ErrMsg'] ?? 'Bilinmeyen banka hatası.';
                    Log::error('Finansbank ödeme onay hatası (Banka Reddi): ' . $errMsg);
                    return new PaymentResponseDTO(false, 'Banka reddetti: ' . $errMsg, $orderId);
                }
            }

            // Bankanın gönderdiği spesifik hata metnini (mdErrorMsg veya ErrMsg) dinamik olarak yakalıyoruz
            $mdErrorMsg = $callbackData['mdErrorMsg'] ?? $callbackData['ErrMsg'] ?? '3D doğrulama başarısız oldu.';
            Log::error('Finansbank 3D doğrulama başarısız. MdStatus: ' . $mdStatus . ' | Hata: ' . $mdErrorMsg);
            
            return new PaymentResponseDTO(false, $mdErrorMsg, $orderId);

        } catch (\Exception $e) {
            Log::error('Finansbank callback doğrulama hatası: ' . $e->getMessage());
            return new PaymentResponseDTO(false, 'Doğrulama sırasında sistem hatası oluştu.');
        }
    }

    private function generate3DFormHtml(PaymentRequestDTO $dto, string $orderId, string $hash, string $rnd, string $mbrId, string $txnType, string $installmentCount): string
    {
        $gatewayUrl = $this->config['api_url'];

        return "<form id='finansbank_3d_form' method='post' action='{$gatewayUrl}'>
            <input type='hidden' name='MbrId' value='{$mbrId}'>
            <input type='hidden' name='MerchantID' value='{$this->config['merchant_id']}'>
            <input type='hidden' name='UserCode' value='{$this->config['user_code']}'>
            <input type='hidden' name='UserPass' value='{$this->config['user_pass']}'>
            <input type='hidden' name='SecureType' value='3DPay'>
            <input type='hidden' name='TxnType' value='{$txnType}'>
            <input type='hidden' name='InstallmentCount' value='{$installmentCount}'>
            <input type='hidden' name='Currency' value='949'>
            <input type='hidden' name='OkUrl' value='{$this->config['return_url']}'>
            <input type='hidden' name='FailUrl' value='{$this->config['return_url']}'>
            <input type='hidden' name='OrderId' value='{$orderId}'>
            <input type='hidden' name='PurchAmount' value='{$dto->tutar}'>
            <input type='hidden' name='Lang' value='TR'>
            <input type='hidden' name='Rnd' value='{$rnd}'>
            <input type='hidden' name='Hash' value='{$hash}'>
            <input type='hidden' name='Pan' value='{$dto->kart_no}'>
            <input type='hidden' name='Cvv2' value='{$dto->cvv}'>
            <input type='hidden' name='Expiry' value='{$dto->skt_yil}{$dto->skt_ay}'>
        </form>
        <script>document.getElementById('finansbank_3d_form').submit();</script>";
    }
}