<?php

namespace App\DTOs;

class PaymentRequestDTO
{
    public string $ad;
    public string $soyad;
    public string $telefon;
    public float $tutar;
    public string $kart_no;
    public string $skt_ay;
    public string $skt_yil;
    public string $cvv;

    public function __construct(
        string $ad,
        string $soyad,
        string $telefon,
        float $tutar,
        string $kart_no,
        string $skt_ay,
        string $skt_yil,
        string $cvv
    ) {
        $this->ad = $ad;
        $this->soyad = $soyad;
        $this->telefon = $telefon;
        $this->tutar = $tutar;
        $this->kart_no = $kart_no;
        $this->skt_ay = $skt_ay;
        $this->skt_yil = $skt_yil;
        $this->cvv = $cvv;
    }
}