<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Screenshot API URL
    |--------------------------------------------------------------------------
    |
    | Base URL for the screenshot API service.
    |
    */

    'api_url' => env('NJ_SCREENSHOT_API_URL', 'http://njscreenshot.test'),

    /*
    |--------------------------------------------------------------------------
    | API Key
    |--------------------------------------------------------------------------
    |
    | API key for authenticating with the screenshot service.
    |
    */

    'api_key' => env('NJ_SCREENSHOT_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Passphrase encrypt
    |--------------------------------------------------------------------------
    |
    | Passphrase for encrypting sensitive data. 
    |
    */

    'passphrase' => env('NJ_SCREENSHOT_PASSPHRASE', ''),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | Timeout in seconds for HTTP requests.
    |
    */

    'timeout' => env('NJ_SCREENSHOT_TIMEOUT', 30),
];
