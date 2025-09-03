<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    /**
     * Menampilkan halaman kasir.
     */
    public function index()
    {
        $menuItems = MenuItem::where('is_visible', true)->latest()->get();
        return view('admin.kasir.index', compact('menuItems'));
    }

    /**
     * Memproses pesanan dari halaman kasir.
     */
    public function placeOrder(Request $request)
    {
        // TAMBAHKAN VALIDASI UNTUK AMOUNT_PAID
        $validated = $request->validate([
            'cart' => 'required|array',
            'cart.*.id' => 'required|exists:menu_items,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:255',
            'amount_paid' => 'required|numeric|min:0', // Validasi uang bayar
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
            
            // Pastikan uang yang dibayar cukup
            if ($validated['amount_paid'] < $totalAmount) {
                return response()->json(['message' => 'Jumlah uang yang dibayarkan kurang.'], 422);
            }

            $orderNumber = 'KPN-' . now()->format('ymd') . strtoupper(Str::random(4));
            while (Order::where('order_number', $orderNumber)->exists()) {
                $orderNumber = 'KPN-' . now()->format('ymd') . strtoupper(Str::random(4));
            }

            // SIMPAN DATA PEMBAYARAN KE DATABASE
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $validated['customer_name'],
                'total_amount' => $totalAmount,
                'status' => 'completed', // Pesanan kasir bisa langsung dianggap selesai
                'amount_paid' => $validated['amount_paid'],
                'change_amount' => $validated['amount_paid'] - $totalAmount,
            ]);

            $order->details()->createMany($orderDetailsData);

            DB::commit();

            return response()->json([
                'message' => 'Pesanan berhasil dibuat!',
                'order_number' => $orderNumber,
                'struk_url' => route('order.struk', $order->order_number)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }
}
