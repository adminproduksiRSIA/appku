<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // nanti bisa diisi statistik singkat dari database
        return view('dashboard.index');
    }
}
