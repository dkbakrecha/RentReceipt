<?php

namespace App\Services;

class AmountInWordsService
{
    private array $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];

    private array $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    public function convert(float $amount): string
    {
        $rupees = (int) floor($amount);
        $paise = (int) round(($amount - $rupees) * 100);

        $words = $this->number($rupees).' Rupees';
        if ($paise > 0) {
            $words .= ' and '.$this->number($paise).' Paise';
        }

        return $words.' Only';
    }

    private function number(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }

        $parts = [];
        $groups = [
            10000000 => 'Crore',
            100000 => 'Lakh',
            1000 => 'Thousand',
        ];

        foreach ($groups as $value => $label) {
            if ($number >= $value) {
                $parts[] = $this->underOneThousand((int) floor($number / $value)).' '.$label;
                $number %= $value;
            }
        }

        if ($number > 0) {
            $parts[] = $this->underOneThousand($number);
        }

        return implode(' ', $parts);
    }

    private function underOneThousand(int $number): string
    {
        $parts = [];
        if ($number >= 100) {
            $parts[] = $this->ones[(int) floor($number / 100)].' Hundred';
            $number %= 100;
        }
        if ($number >= 20) {
            $parts[] = $this->tens[(int) floor($number / 10)];
            $number %= 10;
        }
        if ($number > 0) {
            $parts[] = $this->ones[$number];
        }

        return implode(' ', $parts);
    }
}
