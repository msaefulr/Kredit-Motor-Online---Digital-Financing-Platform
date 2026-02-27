<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->user()->role;

        return match ($role) {
            'master_admin' => view('dashboard.master_admin'),
            'ceo' => view('dashboard.ceo'),
            'marketing' => view('dashboard.marketing'),
            default => view('dashboard.pelanggan'),
        };
    }
}