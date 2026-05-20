<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FinansbankPaymentService;
use App\DTOs\PaymentRequestDTO;

class PaymentController extends Controller
{
    // Ödeme formunu ekrana basar
    public function showForm()
    {
        return view('payment.form');
    }

    // Formdan gelen verileri doğrular ve 3D akışını başlatır
    public function processPayment(Request $request, FinansbankPaymentService $paymentService)
    {
        // Kullanıcı virgül girdiyse otomatik olarak noktaya (standart ondalık formata) çevir
        if ($request->has('tutar')) {
            $request->merge(['tutar' => str_replace(',', '.', $request->tutar)]);
        }
        // Gelen verileri doğrulama (Validasyon)
        $validated = $request->validate([
            'ad'      => 'required|string|max:255',
            'soyad'   => 'required|string|max:255',
            'telefon' => 'required|string|max:20',
            'tutar'   => 'required|numeric|min:1',
            'kart_no' => 'required|string|size:16',
            'skt_ay'  => 'required|string|size:2',
            'skt_yil' => 'required|string|size:2',
            'cvv'     => 'required|string|min:3|max:4',
        ]);

        // Verileri DTO'ya aktarıyoruz
        $dto = new PaymentRequestDTO(
            $validated['ad'],
            $validated['soyad'],
            $validated['telefon'],
            (float)$validated['tutar'],
            $validated['kart_no'],
            $validated['skt_ay'],
            $validated['skt_yil'],
            $validated['cvv']
        );

        // Servisi çağırıp işlemi başlatıyoruz
        $response = $paymentService->initiate3DPayment($dto);

        if ($response->basarili_mi) {
            // Başarılıysa bankanın gizli formunu ekrana basıyoruz (otomatik submit olacak)
            return response($response->yonlendirme_html);
        }

        // Başarısızsa hata mesajıyla forma geri döndürüyoruz
        return back()->withErrors(['error' => $response->mesaj]);
    }

    // Bankadan dönen sonucu (callback) yakalar ve yönlendirme yapar
    public function callback(Request $request, FinansbankPaymentService $paymentService)
    {
        // CSRF doğrulamasını banka dönüşünde kapatmamız gerekecek, bunu Route adımında yapacağız.
        $response = $paymentService->verify3DCallback($request->all());

        if ($response->basarili_mi) {
            // Başarılı sayfasına yönlendir
            return redirect()->route('payment.success')->with('message', $response->mesaj);
        }

        // Hata sayfasına yönlendir
        return redirect()->route('payment.failure')->with('error', $response->mesaj);
    }
}