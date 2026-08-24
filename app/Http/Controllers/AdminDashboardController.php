<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Complaint;
use App\Models\Exchange;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $users = User::count();
        $complaints = Complaint::count();
        $exchanges = Exchange::count();

        $recentComplaints = Complaint::with(['user', 'exchange'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'users',
            'complaints',
            'exchanges',
            'recentComplaints'
        ));
    }
}