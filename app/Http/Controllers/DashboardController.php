<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\RentReceipt;
use App\Models\Tenant;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();
        $month = now()->startOfMonth();

        return view('dashboard', [
            'activeProperties' => Property::where('user_id', $user->id)->where('is_active', true)->count(),
            'activeTenants' => Tenant::where('user_id', $user->id)->count(),
            'receiptsThisMonth' => RentReceipt::where('user_id', $user->id)->where('status', 'issued')->where('issued_at', '>=', $month)->count(),
            'rentThisMonth' => RentReceipt::where('user_id', $user->id)->where('status', 'issued')->where('issued_at', '>=', $month)->sum('amount'),
            'recentReceipts' => RentReceipt::with('agreement.property', 'agreement.tenant')->where('user_id', $user->id)->latest()->limit(5)->get(),
        ]);
    }
}
