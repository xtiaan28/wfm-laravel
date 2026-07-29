<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'arcgis' => [
        'token_url' => env('ARCGIS_TOKEN_URL'),
        'referer' => env('ARCGIS_REFERER'),
        'access_layer_url' => env('ARCGIS_ACCESS_LAYER_URL'),
        'app_name' => env('ARCGIS_APP_NAME', 'WFM'),
        'orders_layer_url' => env('ARCGIS_ORDERS_LAYER_URL'),
        'inspections_table_url' => env('ARCGIS_INSPECTIONS_TABLE_URL'),
    ],

];
