<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('pos.index', compact('products'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|exists:products,id',
            'cart.*.qty' => 'required|integer|min:1',
            'status' => 'required|in:success,pending', // Validasi status dari frontend
            'payment_method' => 'nullable|string', // Boleh null jika pending
            'tendered_amount' => 'nullable|numeric|min:0', 
        ]);

        try {
            DB::beginTransaction();

            $calculatedTotal = 0;
            $orderItemsData = [];

            // 1. Hitung ulang & Potong Stok
            foreach ($request->cart as $item) {
                $product = Product::where('id', $item['id'])->lockForUpdate()->first();

                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi!");
                }

                $subtotal = $product->price * $item['qty'];
                $calculatedTotal += $subtotal;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];

                // Hanya potong stok jika status success (sudah dibayar)
                if ($request->status === 'success') {
                    $product->decrement('stock', $item['qty']);
                }
            }

            $tenderedAmount = 0;
            $changeAmount = 0;

            // 2. Logika Pembayaran
            if ($request->status === 'success') {
                $tenderedAmount = $request->tendered_amount ?? 0;
                if ($tenderedAmount < $calculatedTotal) {
                    throw new \Exception("Uang pembayaran kurang dari total belanja!");
                }
                $changeAmount = $tenderedAmount - $calculatedTotal;
            }

            // 3. Simpan Transaksi
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . date('YmdHis') . '-' . rand(100, 999),
                'total_amount' => $calculatedTotal,
                'tendered_amount' => $request->status === 'success' ? $tenderedAmount : null,
                'change_amount' => $request->status === 'success' ? $changeAmount : null,
                'payment_method' => $request->payment_method ?? 'None',
                'status' => $request->status,
            ]);

            $order->orderItems()->createMany($orderItemsData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $request->status === 'success' ? 'Transaksi berhasil!' : 'Pesanan ditunda (Pending).',
                // Kirim URL struk agar frontend bisa redirect
                'redirect_url' => route('pos.receipt', $order->id) 
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    // Fungsi baru untuk Cetak Struk
    public function receipt($id)
    {
        // Gunakan Eager Loading untuk memanggil data user dan orderItems agar ringan
        $order = Order::with(['user', 'orderItems.product'])->findOrFail($id);
        
        return view('pos.receipt', compact('order'));
    }
}