<?php

return [
    'finansbank' => [
        'api_url'           => env('FINANSBANK_API_URL'),
        'merchant_id'       => env('FINANSBANK_MERCHANT_ID'),
        'terminal_id'       => env('FINANSBANK_TERMINAL_ID'),
        'merchant_password' => env('FINANSBANK_MERCHANT_PASSWORD'),
        'user_code'         => env('FINANSBANK_USER_CODE'),
        'user_pass'         => env('FINANSBANK_USER_PASS'),
        'return_url'        => env('FINANSBANK_3D_RETURN_URL'),
    ],
];