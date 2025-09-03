<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    /**
     * Menampilkan halaman utama dengan daftar menu.
     */
    public function index()
    {
        // Hanya ambil menu yang statusnya 'is_visible' = true
        $menuItems = MenuItem::where('is_visible', true)->latest()->get();
        return view('welcome', compact('menuItems'));
    }

    /**
     * Memproses pesanan dari pelanggan.
     */
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'cart' => 'required|array',
            'cart.*.id' => 'required|exists:menu_items,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $orderDetailsData = [];
            foreach ($validated['cart'] as $item) {
                $menuItem = MenuItem::find($item['id']);
                $totalAmount += $menuItem->price * $item['quantity'];
                
                $orderDetailsData[] = [
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $item['quantity'],
                    'price_at_order' => $menuItem->price,
                ];
            }

            // Membuat nomor pesanan yang lebih unik
            $orderNumber = 'KPN-' . now()->format('ymd') . strtoupper(Str::random(4));
            while (Order::where('order_number', $orderNumber)->exists()) {
                $orderNumber = 'KPN-' . now()->format('ymd') . strtoupper(Str::random(4));
            }

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $validated['customer_name'],
                'total_amount' => $totalAmount,
                'status' => 'pending'
            ]);

            $order->details()->createMany($orderDetailsData);

            DB::commit();

            // Mengembalikan respon JSON dengan URL struk
            return response()->json([
                'message' => 'Pesanan berhasil dibuat!',
                'order_number' => $orderNumber,
                'struk_url' => route('order.struk', $order->order_number)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan saat memproses pesanan.'], 500);
        }
    }

    /**
     * Menampilkan halaman struk untuk pelanggan.
     */
    public function showStruk(Order $order)
    {
        $order->load('details.menuItem');
        // Kita akan membuat view struk khusus untuk pelanggan
        return view('struk_pelanggan', compact('order'));
    }
}

