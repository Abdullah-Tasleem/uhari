<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // Pass counts to the view — replace with real model queries later
        return view('admin.dashboard', [
            'totalUsers'          => \App\Models\User::count(),
            'troveItems'          => 0, // replace with your Trove model count
            'totalWhispers'       => 0, // replace with your Whisper model count
            'activeSubscriptions' => 0, // replace with your Subscription model count
        ]);
    }
}