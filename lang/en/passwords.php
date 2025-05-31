<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Password Reset Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are the default lines which match reasons
    | that are given by the password broker for a password update attempt
    | outcome such as failure due to an invalid password / reset token.
    |
    */

    'reset' => 'Your password has been reset.',
    'sent' => 'We have emailed your password reset link.',
    'throttled' => 'Please wait before retrying.',
    'token' => 'This password reset token is invalid.',
    'user' => "We can't find a user with that email address.",

    // inventory\vendor\laravel\framework\src\Illuminate\Auth\Notifications\ResetPassword.php
    'Reset_Password_Notification' => 'Reset Password Notification',,
    'Reset_Password_Received_Email' => 'You are receiving this email because we received a password reset request for your account.',
    'Reset_Password' => 'Reset_Password',
    'Reset_Password_Expire_Count' => 'This password reset link will expire in :count minutes.',
    'Reset_Password_Not_Request' => 'If you did not request a password reset, no further action is required.',
    // inventory\vendor\laravel\framework\src\Illuminate\Notifications\resources\views\email.blade.php
    'ActionText_Help' => "If you're having trouble clicking the \":actionText\" button, copy and paste the URL below\n".
    'into your web browser: ',

];
