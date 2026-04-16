<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Writer;

class QrCodeController extends Controller
{
    public function generate($data)
    {
        // Decode the base64 encoded URL
        $decodedData = base64_decode($data);

        $renderer = new GDLibRenderer(300);

        $writer = new Writer($renderer);
        $qrCodeImage = $writer->writeString($decodedData);

        return response($qrCodeImage)->header('Content-Type', 'image/png');
    }
}
