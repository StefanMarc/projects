<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('dashboard', [
            'ads' => $user->ads()->latest()->get(),
            'messages' => $user->messages()->latest()->get(),
            'bids' => $user->bids()->latest()->get(),
        ]);
    }
}
