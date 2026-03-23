<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Crypt;

class HashId
{
    public static function encode($id)
    {
        return Crypt::encryptString($id);
    }

    public static function decode($hash)
    {
        try {
            return Crypt::decryptString($hash);
        } catch (\Exception $e) {
            abort(404, 'Invalid property link');
        }
    }
}