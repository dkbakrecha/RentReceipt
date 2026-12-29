<?php

namespace App\Services;

use App\Models\RentReceipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class RentReceiptPdfService
{
    public function generate(RentReceipt $receipt): string
    {
        $pdf = Pdf::loadView('receipts.pdf', [
            'pages' => [[$receipt, null]],
            'amountInWords' => app(AmountInWordsService::class),
        ])->setPaper('a4', 'portrait');
        $path = "private/receipts/{$receipt->user_id}/{$receipt->receipt_number}.pdf";
        Storage::disk('local')->put($path, $pdf->output());
        $receipt->update(['pdf_path' => $path]);

        return $path;
    }

    public function batch(iterable $receipts): string
    {
        $items = collect($receipts)->values();
        $pages = $items->chunk(2)->map(fn ($pair) => [$pair->get(0), $pair->get(1)])->all();

        $pdf = Pdf::loadView('receipts.pdf', [
            'pages' => $pages,
            'amountInWords' => app(AmountInWordsService::class),
        ])->setPaper('a4', 'portrait');

        return $pdf->output();
    }
}
