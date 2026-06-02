<?php

namespace App\Http\Controllers;

use App\Models\CustomerDetail;

class AdminPanelController extends Controller
{
    public function index()
    {
        $customers = CustomerDetail::all(); // সব ডাটা নিলে

        return view('admin_panel', compact('customers'));
    }
}
