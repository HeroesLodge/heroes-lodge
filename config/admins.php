<?php

return [
    'dev' => [
        'first_name' => env('DEV_ADMIN_FIRST_NAME', 'Dev'),
        'last_name' => env('DEV_ADMIN_LAST_NAME', 'Admin'),
        'username' => env('DEV_ADMIN_USERNAME', 'devadmin'),
        'email' => env('DEV_ADMIN_EMAIL'),
        'password' => env('DEV_ADMIN_PASSWORD'),
    ],
    'head' => [
        'first_name' => env('HEAD_ADMIN_FIRST_NAME', 'Head'),
        'last_name' => env('HEAD_ADMIN_LAST_NAME', 'Admin'),
        'username' => env('HEAD_ADMIN_USERNAME', 'headadmin'),
        'email' => env('HEAD_ADMIN_EMAIL'),
        'password' => env('HEAD_ADMIN_PASSWORD'),
    ],
];


