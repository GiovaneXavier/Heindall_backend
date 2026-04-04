<?php

return [
    'token_hmac_key' => env('TOKEN_HMAC_KEY', ''),
    'qr_hmac_key'    => env('QR_HMAC_KEY', ''),
    'schema'         => env('ACCESS_SCHEMA', 'access_control'),

    'employee' => [
        'table'        => env('EMPLOYEE_TABLE', 'dbo.employees'),
        'id_column'    => env('EMPLOYEE_ID_COLUMN', 'id'),
        'name_column'  => env('EMPLOYEE_NAME_COLUMN', 'name'),
        'photo_column' => env('EMPLOYEE_PHOTO_COLUMN', 'photo_url'),
    ],
];
