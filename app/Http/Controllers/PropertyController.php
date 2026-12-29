<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::where('user_id', Auth::id())->latest()->paginate(15);
        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'property_type' => 'required|in:Residential,Commercial',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|digits:6',
        ]);
        Auth::user()->properties()->create($validated);
        return redirect()->route('properties.index')->with('success', 'Property added.');
    }

    public function edit(Property $property)
    {
        $this->authorize('update', $property);
        return view('properties.form', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $this->authorize('update', $property);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'property_type' => 'required|in:Residential,Commercial',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|digits:6',
            'is_active' => 'sometimes|boolean',
        ]);
        $property->update($validated);
        return redirect()->route('properties.index')->with('success', 'Property updated.');
    }

    public function destroy(Property $property)
    {
        $this->authorize('delete', $property);
        $property->update(['is_active' => false]);
        return back()->with('success', 'Property deactivated.');
    }
}
