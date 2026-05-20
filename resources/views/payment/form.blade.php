<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Güvenli Ödeme Sayfası</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; align-items: center; }
        .card-wrapper { background: #ffffff; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); overflow: hidden; border: none; }
        .credit-card-box { background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); border-radius: 15px; color: white; padding: 25px; min-height: 210px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 8px 20px rgba(0,0,0,0.2); transition: all 0.3s ease; }
        .card-number { font-size: 1.3rem; letter-spacing: 3px; margin-top: 20px; font-family: 'Courier New', Courier, monospace; }
        .form-control:focus { border-color: #203a43; box-shadow: 0 0 0 0.25rem rgba(32, 58, 67, 0.25); }
        .btn-pay { background: linear-gradient(135deg, #11998e, #38ef7d); border: none; color: white; font-weight: 600; padding: 12px; border-radius: 8px; transition: all 0.3s ease; }
        .btn-pay:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(56, 239, 125, 0.4); color: white; }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-wrapper p-4 p-md-5">
                <div class="row g-5">
                    
                    <div class="col-md-5 d-flex flex-column justify-content-center border-end pe-md-5">
                        <div class="credit-card-box mb-4" id="visual_card">
                            <div class="d-flex justify-content-between align-items-center">
                                <i class="fa-solid fa-microchip fa-2xl text-warning"></i>
                                <span class="fw-bold italic text-white-50">3D SECURE</span>
                            </div>
                            <div class="card-number text-center" id="card_number_display">•••• •••• •••• ••••</div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div style="max-width: 70%; overflow: hidden;">
                                    <small class="text-white-50 d-block" style="font-size: 10px;">KART SAHİBİ</small>
                                    <span class="small fw-semibold text-truncate d-block" id="card_holder_display">AD SOYAD</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-white-50 d-block" style="font-size: 10px;">SKT</small>
                                    <span class="small fw-semibold" id="card_expiry_display">••/••</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-muted small text-center">
                            <i class="fa-solid fa-lock text-success me-2"></i> 256-bit SSL şifreleme ile bilgileriniz güvendedir.
                        </div>
                    </div>

                    <div class="col-md-7 ps-md-5">
                        <h3 class="mb-4 text-dark fw-bold">Güvenli Ödeme Formu</h3>
                        
                        @if($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm rounded-3">
                                <ul class="margin-0 py-0 ps-3 mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('payment.process') }}" method="POST">
                            @csrf
                            
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label text-secondary small fw-semibold">Ad</label>
                                    <input type="text" class="form-control" name="ad" id="ad" required value="{{ old('ad') }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-secondary small fw-semibold">Soyad</label>
                                    <input type="text" class="form-control" name="soyad" id="soyad" required value="{{ old('soyad') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-secondary small fw-semibold">Telefon Numarası</label>
                                    <input type="text" class="form-control" name="telefon" placeholder="0555XXXXXXX" required value="{{ old('telefon') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-secondary small fw-semibold">Çekilecek Tutar (TL)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-secondary">₺</span>
                                        <input type="text" inputmode="decimal" class="form-control fw-bold text-dark" name="tutar" id="tutar" placeholder="1.00" required value="{{ old('tutar', '1.00') }}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-secondary small fw-semibold">Kart Numarası</label>
                                    <input type="text" class="form-control" name="kart_no" id="kart_no" maxlength="16" placeholder="4155XXXXXXXXXXXX" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label text-secondary small fw-semibold">Son Kul. Ay</label>
                                    <input type="text" class="form-control" name="skt_ay" id="skt_ay" maxlength="2" placeholder="MM" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label text-secondary small fw-semibold">Son Kul. Yıl</label>
                                    <input type="text" class="form-control" name="skt_yil" id="skt_yil" maxlength="2" placeholder="YY" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label text-secondary small fw-semibold">CVV / CVC</label>
                                    <input type="text" class="form-control" name="cvv" id="cvv" maxlength="4" placeholder="123" required>
                                </div>
                            </div>

                            <button type="submit" class="btn-pay w-100 mt-4 fs-5">
                                <i class="fa-solid fa-shield-halved me-2"></i> Ödemeyi Güvenli Başlat
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Tutar alanındaki Virgülü anında Noktaya çevirme
    document.getElementById('tutar').addEventListener('input', function (e) {
        // İçindeki rakam ve nokta/virgül harici şeyleri sil, virgülü noktaya çevir
        let val = this.value.replace(/[^0-9.,]/g, '').replace(/,/g, '.');
        this.value = val;
    });

    // 2. Dinamik Kart İsim Güncelleme
    const updateName = () => {
        let ad = document.getElementById('ad').value.trim();
        let soyad = document.getElementById('soyad').value.trim();
        let fullname = (ad + ' ' + soyad).trim();
        document.getElementById('card_holder_display').innerText = fullname === '' ? 'AD SOYAD' : fullname.toUpperCase();
    };
    document.getElementById('ad').addEventListener('input', updateName);
    document.getElementById('soyad').addEventListener('input', updateName);

    // 3. Dinamik Kart Numarası Güncelleme
    document.getElementById('kart_no').addEventListener('input', function (e) {
        // Sadece rakam girilmesine izin ver
        let val = this.value.replace(/\D/g, '');
        this.value = val;
        
        // Boşluklu format oluştur (Eksik yerlere nokta koyar)
        let displayStr = val.padEnd(16, '•');
        let formatted = displayStr.match(/.{1,4}/g).join(' ');
        document.getElementById('card_number_display').innerText = formatted;
    });

    // 4. Dinamik Son Kullanma Tarihi Güncelleme
    const updateExpiry = () => {
        // Girilen sadece rakam olsun
        document.getElementById('skt_ay').value = document.getElementById('skt_ay').value.replace(/\D/g, '');
        document.getElementById('skt_yil').value = document.getElementById('skt_yil').value.replace(/\D/g, '');

        let ay = document.getElementById('skt_ay').value;
        let yil = document.getElementById('skt_yil').value;
        
        let displayAy = ay === '' ? '••' : ay.padStart(2, '0');
        let displayYil = yil === '' ? '••' : yil.padStart(2, '0');
        
        document.getElementById('card_expiry_display').innerText = `${displayAy}/${displayYil}`;
    };
    document.getElementById('skt_ay').addEventListener('input', updateExpiry);
    document.getElementById('skt_yil').addEventListener('input', updateExpiry);

    // CVV alanında sadece rakam olsun
    document.getElementById('cvv').addEventListener('input', function(e) {
        this.value = this.value.replace(/\D/g, '');
    });
</script>

</body>
</html>