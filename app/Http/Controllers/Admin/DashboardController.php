<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller // Pastikan extends Controller
{
    public function __construct()
    {
        // Middleware yang benar
        $this->middleware('auth');
        $this->middleware('verified');
    }

    public function index()
    {
        return view('dashboard');
    }
}
