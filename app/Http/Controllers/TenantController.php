<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::where('user_id', Auth::id())->latest()->paginate(15);
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('tenants.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'pan' => 'nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/',
            'address' => 'nullable|string',
        ]);
        Auth::user()->tenants()->create($validated);
        return redirect()->route('tenants.index')->with('success', 'Tenant added.');
    }

    public function edit(Tenant $tenant)
    {
        $this->authorize('update', $tenant);
        return view('tenants.form', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $this->authorize('update', $tenant);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'pan' => 'nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/',
            'address' => 'nullable|string',
        ]);
        $tenant->update($validated);
        return redirect()->route('tenants.index')->with('success', 'Tenant updated.');
    }

    public function destroy(Tenant $tenant)
    {
        $this->authorize('delete', $tenant);
        $tenant->delete();
        return back()->with('success', 'Tenant deleted.');
    }
}
