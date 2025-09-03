<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah pesanan yang masih 'pending'
        $pendingOrders = Order::where('status', 'pending')->count();

        // Menghitung total pendapatan untuk pesanan yang 'completed' hari ini
        $todaysRevenue = Order::where('status', 'completed')
                              ->whereDate('created_at', Carbon::today())
                              ->sum('total_amount');

        // Menghitung jumlah semua menu yang ada
        $totalMenus = MenuItem::count();

        // Mengambil 5 pesanan terbaru yang masih 'pending'
        $latestPendingOrders = Order::where('status', 'pending')
                                    ->latest()
                                    ->take(5)
                                    ->get();

        // Mengirim semua data ke view
        return view('admin.dashboard', compact(
            'pendingOrders',
            'todaysRevenue',
            'totalMenus',
            'latestPendingOrders'
        ));
    }
}
