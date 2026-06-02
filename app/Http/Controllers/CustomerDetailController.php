<?php

namespace App\Http\Controllers;

use App\Models\CustomerDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomerDetailController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:20',
            'address' => 'required',
            'email' => 'nullable|email',
            'notes' => 'nullable',
        ]);

        CustomerDetail::create($validated);

        return redirect('/')->with('success', 'Customer saved successfully.');
    }
}
