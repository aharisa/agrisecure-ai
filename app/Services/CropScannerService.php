<?php

namespace App\Services;

class CropScannerService
{
    public function analyze()
    {
        return [
            'success' => true,

            'message' => 'Scanner Ready'
        ];
    }
}