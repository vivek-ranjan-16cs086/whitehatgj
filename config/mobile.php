<?php

return [
    'enabled' => in_array(env('APP_ENV'), ['local', 'testing'], true)
        || (env('MOBILE_OTP_ENABLED', false) && env('OTP_SMS_URL') && (env('OTP_SMS_TOKEN') || env('TWOFACTOR_API_KEY'))),
    'endpoint' => env('OTP_SMS_URL'),
    // Keep compatibility with the existing production environment variable.
    'token' => env('OTP_SMS_TOKEN', env('TWOFACTOR_API_KEY')),
];
