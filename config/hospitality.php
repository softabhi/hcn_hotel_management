<?php

return [
    'default_hold_minutes' => (int) env('HCN_DEFAULT_HOLD_MINUTES', 30),
    'guest_doc_retention_days' => (int) env('HCN_GUEST_DOC_RETENTION_DAYS', 365),

    'whatsapp' => [
        'driver' => env('WHATSAPP_DRIVER', 'sandbox'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'access_token' => env('WHATSAPP_ACCESS_TOKEN'),
        'api_version' => env('WHATSAPP_API_VERSION', 'v21.0'),
        'verify_token' => env('WHATSAPP_VERIFY_TOKEN'),
    ],

    'payment' => [
        'driver' => env('PAYMENT_GATEWAY_DRIVER', 'sandbox_hosted'),
        'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET', 'hcn-local-webhook-secret-change-me'),
        'razorpay_key_id' => env('RAZORPAY_KEY_ID'),
        'razorpay_key_secret' => env('RAZORPAY_KEY_SECRET'),
        'stripe_key' => env('STRIPE_KEY'),
        'stripe_secret' => env('STRIPE_SECRET'),
    ],

    'google_maps_api_key' => env('GOOGLE_MAPS_API_KEY'),
];
