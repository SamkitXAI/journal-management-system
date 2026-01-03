<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // You can return different dashboards based on role
        // or journal assignments here if needed

        return view('dashboard.index', compact('user'));
    }
}
