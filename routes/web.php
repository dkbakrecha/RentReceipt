<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandlordProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RentReceiptController;
use App\Http\Controllers\TenancyAgreementController;
use App\Http\Controllers\TenantController;
use App\Models\User;
use App\Models\RentReceipt;
use App\Services\RentReceiptPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->isSuperAdmin()) {
        $landlordCount = User::where('role', 'landlord')
            ->where(function ($query) {
                $query->whereDoesntHave('subscription')
                    ->orWhereIn('id', \App\Models\Subscription::whereIn('plan', ['free', 'pro'])->pluck('user_id'));
            })
            ->count();

        return view('admin.dashboard', [
            'landlordCount' => $landlordCount,
            'receiptCount' => RentReceipt::count(),
        ]);
    }

    return app(DashboardController::class)();
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('landlord')->group(function () {
        Route::get('/landlord-profile', [LandlordProfileController::class, 'edit'])->name('landlord-profile.edit');
        Route::put('/landlord-profile', [LandlordProfileController::class, 'update'])->name('landlord-profile.update');

        Route::resource('properties', PropertyController::class)->except(['show']);
        Route::resource('tenants', TenantController::class)->except(['show']);
        Route::resource('agreements', TenancyAgreementController::class)->except(['show']);

        Route::get('/receipts', [RentReceiptController::class, 'index'])->name('receipts.index');
        Route::get('/receipts/create', [RentReceiptController::class, 'create'])->name('receipts.create');
        Route::post('/receipts', [RentReceiptController::class, 'store'])->name('receipts.store');
        Route::post('/receipts/bulk-print', [RentReceiptController::class, 'bulkPrint'])->name('receipts.bulk-print');
        Route::get('/receipts/{receipt}', [RentReceiptController::class, 'show'])->name('receipts.show');
        Route::get('/receipts/{receipt}/download', [RentReceiptController::class, 'download'])->name('receipts.download');
        Route::post('/receipts/{receipt}/cancel', [RentReceiptController::class, 'cancel'])->name('receipts.cancel');
    });

    Route::middleware('can:manage-users')->group(function () {
        Route::get('/admin/users', function () {
            $users = User::with(['landlordProfile', 'subscription'])
                ->where('role', 'landlord')
                ->latest()
                ->paginate(20);
            return view('admin.users', compact('users'));
        })->name('admin.users');

        Route::get('/admin/users/{user}/edit', function (User $user) {
            abort_if($user->isSuperAdmin(), 404);
            $user->load(['landlordProfile', 'subscription']);
            return view('admin.users-edit', compact('user'));
        })->name('admin.users.edit');

        Route::patch('/admin/users/{user}', function (Request $request, User $user) {
            abort_if($user->isSuperAdmin(), 404);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,'.$user->id,
                'phone' => 'nullable|string|max:20',
                'plan' => 'required|in:free,basic,pro',
                'status' => 'required|in:active,cancelled,expired',
                'expires_at' => 'nullable|date',
            ]);

            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);
            $user->landlordProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'address' => $user->landlordProfile->address ?? '',
                ]
            );
            $user->subscription()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'plan' => $validated['plan'],
                    'status' => $validated['status'],
                    'started_at' => now(),
                    'expires_at' => $validated['expires_at'],
                ]
            );

            return redirect()->route('admin.users')->with('success', 'Landlord updated.');
        })->name('admin.users.update');

        Route::patch('/admin/users/{user}/role', function (Request $request, User $user) {
            abort_if($user->isSuperAdmin() && $request->user()->id !== $user->id, 403);
            $request->validate(['role' => 'required|in:landlord,super_admin']);
            $user->update(['role' => $request->role]);
            return back()->with('success', 'User role updated.');
        })->name('admin.users.role');

        Route::get('/admin/users/{user}/receipts/print', function (Request $request, User $user) {
            abort_if($user->isSuperAdmin(), 403);
            $validated = $request->validate(['month' => 'required|date_format:Y-m']);
            $receipts = RentReceipt::where('user_id', $user->id)
                ->where('status', 'issued')
                ->whereYear('rent_period', substr($validated['month'], 0, 4))
                ->whereMonth('rent_period', substr($validated['month'], 5, 2))
                ->orderBy('id')
                ->get();

            abort_if($receipts->isEmpty(), 404);

            return response(app(RentReceiptPdfService::class)->batch($receipts), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="rent-receipts-'.$validated['month'].'.pdf"',
            ]);
        })->name('admin.users.receipts.print');

        Route::get('/admin/subscriptions', function () {
            $users = User::with('subscription')->where('role', 'landlord')->latest()->paginate(20);
            return view('admin.subscriptions', compact('users'));
        })->name('admin.subscriptions');

        Route::patch('/admin/subscriptions/{user}', function (Request $request, User $user) {
            abort_if($user->isSuperAdmin(), 403);
            $validated = $request->validate([
                'plan' => 'required|in:free,basic,pro',
                'status' => 'required|in:active,cancelled,expired',
                'expires_at' => 'nullable|date',
            ]);
            $validated['started_at'] = now();
            $user->subscription()->updateOrCreate(['user_id' => $user->id], $validated);
            return back()->with('success', 'Subscription updated.');
        })->name('admin.subscriptions.update');
    });
});

require __DIR__.'/auth.php';
