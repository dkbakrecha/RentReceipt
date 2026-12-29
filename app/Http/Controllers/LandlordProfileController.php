<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LandlordProfileController extends Controller
{
    public function edit()
    {
        return view('landlord.edit', ['profile' => Auth::user()->landlordProfile]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'pan' => ['nullable', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
        ]);

        Auth::user()->landlordProfile()->updateOrCreate(['user_id' => Auth::id()], $validated);

        return back()->with('success', 'Landlord profile saved.');
    }
}
