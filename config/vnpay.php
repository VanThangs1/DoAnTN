<?php

return [
    'tmnCode' => env('VNPAY_TMNCODE'),
    'hashSecret' => env('VNPAY_HASHSECRET'),
    'url' => [
        'payment' => env('VNPAY_URL_SANDBOX'), // Link tạo thanh toán
        'api' => env('VNPAY_API_SANDBOX'),     // Link truy vấn/hoàn tiền
    ],
    // Các cấu hình mặc định khác
    'version' => '2.1.0',
    'currCode' => 'VND',
    'command' => 'pay',
    'orderType' => 'other',
];