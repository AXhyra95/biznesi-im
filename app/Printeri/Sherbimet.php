<?php

namespace App\Printeri;
use App\Printeri\Sherbimet;

class Sherbimet {

    public static function getTextWidth($text, $fontSize = 1) {
        $charWidth = 1; // This is a rough estimate
        return mb_strlen($text, 'UTF-8') * $charWidth;
    }

    public static function justifyText($text, $lineWidth) {
        $words = explode('|', $text);
        $wordCount = count($words);
        if ($wordCount == 1) {
            return $text; // No justification needed for a single word
        }

        // Calculate total text width and available space
        $textWidth = Sherbimet::getTextWidth($text);
        $totalSpaceWidth = $lineWidth - $textWidth;

        // Calculate space width between words
        $spaceBetweenWords = intval($totalSpaceWidth / ($wordCount - 1));

        // Construct the justified text
        $justifiedText = '';
        foreach ($words as $index => $word) {
            $justifiedText .= $word;
            if ($index < $wordCount - 1) {
                $justifiedText .= str_repeat(' ', $spaceBetweenWords);
            }
        }

        return $justifiedText;
    }
}
