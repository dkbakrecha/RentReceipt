<?php

namespace App\Services;

use App\Models\RentReceipt;
use Illuminate\Support\Str;

class ReceiptNumberService
{
    public function placeholder(int $userId): string
    {
        return 'PENDING-'.$userId.'-'.Str::uuid();
    }

    public function forReceipt(RentReceipt $receipt): string
    {
        $period = $receipt->rent_period;

        return sprintf(
            'R%02d%02d%03d%06d',
            $period->format('y'),
            $period->format('m'),
            $receipt->user_id,
            $receipt->id
        );
    }
}
