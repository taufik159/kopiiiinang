<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar transaksi yang sudah selesai.
     */
    public function index()
    {
        // Ambil semua pesanan yang statusnya 'completed'
        $completedOrders = Order::where('status', 'completed')
                                ->latest()
                                ->paginate(20);
                                
        return view('admin.transaksi.index', compact('completedOrders'));
    }
}
