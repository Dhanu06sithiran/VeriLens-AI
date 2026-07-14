<?php

namespace App\Services;

use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Support\Facades\Log;

class OcrService
{
    public function extractText(string $imagePath): string
    {
        try {

            $text = (new TesseractOCR($imagePath))
                ->executable('C:\Program Files\Tesseract-OCR\tesseract.exe')
                ->lang('eng')
                ->run();

            Log::info('OCR Extracted Text: '.$text);

            if (!empty(trim($text))) {
                return $text;
            }

        } catch (\Exception $e) {

            Log::error('Tesseract OCR Error: '.$e->getMessage());

        }

        return "Failed to extract text from image.";
    }
}