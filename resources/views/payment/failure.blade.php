<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme Başarısız</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .failure-card { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 450px; width: 100%; border: none; text-align: center; }
        .icon-circle { width: 80px; height: 80px; background: rgba(220, 53, 69, 0.1); color: #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 2.5rem; }
        .btn-retry { background: #dc3545; border: none; color: white; padding: 12px 25px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-block; transition: background 0.3s; }
        .btn-retry:hover { background: #c82333; color: white; }
    </style>
</head>
<body>

<div class="failure-card">
    <div class="icon-circle">
        <i class="fa-solid fa-circle-xmark"></i>
    </div>
    <h3 class="text-dark fw-bold mb-2">Ödeme Başarısız</h3>
    <p class="text-secondary mb-4">İşleminiz banka tarafından reddedildi.</p>

    <div class="bg-light p-3 rounded-3 mb-4 text-start small text-muted">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span>Hata Açıklaması:</span>
            <span class="text-danger fw-semibold text-end" style="max-width: 65%;">{{ session('error') ?? '3D doğrulama başarısız oldu.' }}</span>
        </div>
        <div class="d-flex justify-content-between mt-2">
            <span>Zaman:</span>
            <span>{{ now()->format('d.m.Y H:i') }}</span>
        </div>
    </div>

    <a href="{{ route('payment.form') }}" class="btn-retry w-100">
        <i class="fa-solid fa-rotate-left me-2"></i> Bilgileri Düzenle ve Tekrar Dene
    </a>
</div>

</body>
</html>