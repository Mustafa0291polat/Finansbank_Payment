<?php

namespace App\DTOs;

class PaymentResponseDTO
{
    public bool $basarili_mi;
    public string $mesaj;
    public ?string $islem_id;
    public ?string $yonlendirme_html; 

    public function __construct(
        bool $basarili_mi, 
        string $mesaj, 
        ?string $islem_id = null, 
        ?string $yonlendirme_html = null
    ) {
        $this->basarili_mi = $basarili_mi;
        $this->mesaj = $mesaj;
        $this->islem_id = $islem_id;
        $this->yonlendirme_html = $yonlendirme_html;
    }
}