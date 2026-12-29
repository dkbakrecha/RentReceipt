<?php

namespace App\Http\Controllers;

use App\Models\RentReceipt;
use App\Models\TenancyAgreement;
use App\Services\RentReceiptPdfService;
use App\Services\RentReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RentReceiptController extends Controller
{
    public function index(Request $request)
    {
        $receipts = RentReceipt::with('agreement.property', 'agreement.tenant')
            ->where('user_id', Auth::id())
            ->when($request->search, fn ($query, $search) => $query->where('receipt_number', 'like', "%$search%"))
            ->latest()->paginate(15)->withQueryString();
        return view('receipts.index', compact('receipts'));
    }

    public function create()
    {
        $agreements = TenancyAgreement::with(['property', 'tenant'])
            ->where('user_id', Auth::id())->where('status', 'active')->get();
        return view('receipts.create', compact('agreements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'agreement_id' => 'required|integer',
            'rent_period' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date|before_or_equal:today',
            'payment_mode' => 'required|in:Cash,UPI,Bank Transfer,Cheque,Other',
            'transaction_reference' => 'nullable|string|max:255',
        ]);
        $agreement = TenancyAgreement::where('user_id', Auth::id())->findOrFail($validated['agreement_id']);
        $receipt = app(RentReceiptService::class)->create($validated, $agreement);
        return redirect()->route('receipts.show', $receipt)->with('success', 'Receipt generated.');
    }

    public function show(RentReceipt $receipt)
    {
        $this->authorize('view', $receipt);
        $receipt->load('agreement.property', 'agreement.tenant');
        return view('receipts.show', compact('receipt'));
    }

    public function download(RentReceipt $receipt)
    {
        $this->authorize('view', $receipt);
        abort_if($receipt->status !== 'issued' || !$receipt->pdf_path, 404);
        return Storage::disk('local')->download($receipt->pdf_path, $receipt->receipt_number.'.pdf');
    }

    public function bulkPrint(Request $request)
    {
        $validated = $request->validate([
            'receipt_ids' => 'required|array|min:1',
            'receipt_ids.*' => 'integer',
        ]);

        $receipts = RentReceipt::where('user_id', Auth::id())
            ->where('status', 'issued')
            ->whereIn('id', $validated['receipt_ids'])
            ->orderBy('id')
            ->get();

        abort_if($receipts->isEmpty(), 404);

        return response(app(RentReceiptPdfService::class)->batch($receipts), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="rent-receipts-batch.pdf"',
        ]);
    }

    public function cancel(Request $request, RentReceipt $receipt)
    {
        $this->authorize('update', $receipt);
        $validated = $request->validate(['cancellation_reason' => 'required|string|max:2000']);
        $receipt->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $validated['cancellation_reason'],
        ]);
        return back()->with('success', 'Receipt cancelled.');
    }
}
