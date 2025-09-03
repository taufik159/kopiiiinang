<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan.
     */
    public function index()
    {
        // Urutkan pesanan berdasarkan status, lalu tanggal terbaru
        $orders = Order::orderByRaw("FIELD(status, 'pending', 'processing', 'ready_for_pickup', 'completed', 'cancelled')")
                       ->latest()
                       ->paginate(15);
                       
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail satu pesanan.
     */
    public function show(Order $order)
    {
        $order->load('details.menuItem');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Memperbarui status pesanan.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,ready_for_pickup,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Status pesanan berhasil diperbarui!');
    }
    
    /**
     * Menampilkan halaman struk untuk dicetak.
     * INI ADALAH METHOD YANG HILANG DAN SEKARANG DITAMBAHKAN
     */
    public function print(Order $order)
    {
        $order->load('details.menuItem');
        // Arahkan ke view struk yang benar
        return view('admin.orders.struk', compact('order'));
    }

    /**
     * Menghapus pesanan dari database.
     */
    public function destroy(Order $order)
    {
        // Hapus terlebih dahulu semua detail pesanan yang terkait
        $order->details()->delete();
        
        // Hapus pesanan utama
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus!');
    }
}

