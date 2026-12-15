<?php

return [
    'enabled' => in_array(env('APP_ENV'), ['local', 'testing'], true)
        || (env('MOBILE_OTP_ENABLED', false) && env('OTP_SMS_URL') && env('OTP_SMS_TOKEN')),
    'endpoint' => env('OTP_SMS_URL'),
    'token' => env('OTP_SMS_TOKEN'),
];
