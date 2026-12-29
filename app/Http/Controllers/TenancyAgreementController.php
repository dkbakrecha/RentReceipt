<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\TenancyAgreement;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenancyAgreementController extends Controller
{
    public function index()
    {
        $agreements = TenancyAgreement::with(['property', 'tenant'])
            ->where('user_id', Auth::id())->latest()->paginate(15);
        return view('agreements.index', compact('agreements'));
    }

    public function create()
    {
        $properties = Property::where('user_id', Auth::id())->where('is_active', true)->get();
        $tenants = Tenant::where('user_id', Auth::id())->get();
        return view('agreements.form', compact('properties', 'tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|integer',
            'tenant_id' => 'required|integer',
            'rent_amount' => 'required|numeric|min:1',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'rent_due_day' => 'required|integer|between:1,31',
            'status' => 'required|in:active,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $validated['property_id'] = Property::where('user_id', Auth::id())->findOrFail($validated['property_id'])->id;
        $validated['tenant_id'] = Tenant::where('user_id', Auth::id())->findOrFail($validated['tenant_id'])->id;
        Auth::user()->tenancyAgreements()->create($validated);

        return redirect()->route('agreements.index')->with('success', 'Agreement created.');
    }

    public function edit(TenancyAgreement $agreement)
    {
        $this->authorize('update', $agreement);
        $properties = Property::where('user_id', Auth::id())->get();
        $tenants = Tenant::where('user_id', Auth::id())->get();
        return view('agreements.form', compact('agreement', 'properties', 'tenants'));
    }

    public function update(Request $request, TenancyAgreement $agreement)
    {
        $this->authorize('update', $agreement);
        $validated = $request->validate([
            'property_id' => 'required|integer',
            'tenant_id' => 'required|integer',
            'rent_amount' => 'required|numeric|min:1',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'rent_due_day' => 'required|integer|between:1,31',
            'status' => 'required|in:active,completed,cancelled',
            'notes' => 'nullable|string',
        ]);
        $validated['property_id'] = Property::where('user_id', Auth::id())->findOrFail($validated['property_id'])->id;
        $validated['tenant_id'] = Tenant::where('user_id', Auth::id())->findOrFail($validated['tenant_id'])->id;
        $agreement->update($validated);
        return redirect()->route('agreements.index')->with('success', 'Agreement updated.');
    }

    public function destroy(TenancyAgreement $agreement)
    {
        $this->authorize('delete', $agreement);
        $agreement->delete();
        return back()->with('success', 'Agreement deleted.');
    }
}
