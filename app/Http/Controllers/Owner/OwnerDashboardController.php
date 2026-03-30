<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue' => Order::sum('total_amount'),
            'total_users' => User::count(),
            'total_admins' => User::where('role', 'Admin')->count(),
            'recent_orders' => Order::with('user')->latest()->take(10)->get(),
        ];

        return view('owner.dashboard', compact('stats'));
    }

    public function users()
    {
        $users = User::latest()->paginate(20);
        return view('owner.users', compact('users'));
    }

    public function analytics()
    {
        $revenueData = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_amount) as total')
        )
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->take(14)
        ->get();

        return view('owner.analytics', compact('revenueData'));
    }

    public function settings()
    {
        // Settings page mock for now
        return view('owner.settings');
    }
}
