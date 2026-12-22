<?php

use Illuminate\Support\Facades\Http;


function convertNumberToWords($number)
{
    $words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    );

    $digits = array(
        '',
        'Thousand',
        'Lakh',
        'Crore'
    );

    if ($number == 0) {
        return 'Zero';
    }

    $result = '';
    $place = 0;

    // Split the number into groups of 3 digits from right to left
    while ($number > 0) {
        $remainder = $number % 1000; // Get the last 3 digits
        $number = floor($number / 1000); // Remove last 3 digits

        if ($remainder > 0) {
            $result = convertThreeDigits($remainder, $words) . ' ' . $digits[$place] . ' ' . $result;
        }

        $place++;
    }

    return trim($result);
}


function convertThreeDigits($number, $words)
{
    $result = '';

    if ($number >= 100) {
        $hundreds = floor($number / 100);
        $result .= $words[$hundreds] . ' Hundred ';
        $number %= 100;
    }

    if ($number >= 20) {
        $tens = floor($number / 10) * 10;
        $result .= $words[$tens] . ' ';
        $number %= 10;
    }

    if ($number > 0) {
        $result .= $words[$number] . ' ';
    }

    return trim($result);
}
