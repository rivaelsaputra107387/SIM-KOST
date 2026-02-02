<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.serverKey');         // ✅ CamelCase
        Config::$clientKey = config('midtrans.clientKey');         // (opsional, hanya untuk front-end)
        Config::$isProduction = config('midtrans.isProduction');   // ✅ CamelCase
        Config::$isSanitized = config('midtrans.isSanitized');     // ✅ CamelCase
        Config::$is3ds = config('midtrans.is3ds');                 // ✅ CamelCase
    }

    public function createTransaction($params)
    {
        return Snap::createTransaction($params);
    }

    public function getSnapToken($params)
    {
        return Snap::getSnapToken($params);
    }
}
