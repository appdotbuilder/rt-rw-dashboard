<?php

namespace App\Services;

use App\Models\CorrespondenceLetter;

class LetterNumberService
{
    /**
     * Generate a unique letter number based on letter type.
     *
     * @param string $letterType
     * @return string
     */
    public static function generate(string $letterType): string
    {
        $prefix = match($letterType) {
            'domicile' => 'DOM',
            'event_permit' => 'EVT',
            'introduction' => 'INT',
            default => 'LET'
        };
        
        $year = date('Y');
        $month = date('m');
        
        $lastLetter = CorrespondenceLetter::where('letter_type', $letterType)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->latest()
            ->first();
        
        $sequence = $lastLetter ? (int)substr($lastLetter->letter_number, -3) + 1 : 1;
        
        return sprintf('%s/%s/%s/%03d', $prefix, $month, $year, $sequence);
    }
}