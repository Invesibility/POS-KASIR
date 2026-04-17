<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Set default tanggal: awal bulan sampai hari ini (jika tidak ada filter)
        $startDate = $request->filled('start_date') ? $request->start_date : Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->filled('end_date') ? $request->end_date : Carbon::now()->format('Y-m-d');

        // Mulai Query dengan Eager Loading untuk efisiensi
        $query = Order::with('user');

        // Terapkan Filter Tanggal (Perhatikan penambahan waktu 23:59:59)
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                $startDate . ' 00:00:00', 
                $endDate . ' 23:59:59'
            ]);
        }

        // Kloning query untuk menghitung total pendapatan (HANYA YANG SUCCESS)
        // Kita clone agar kondisi filter tanggal tetap terbawa, tapi tanpa paginasi
        $totalRevenue = (clone $query)->where('status', 'success')->sum('total_amount');

        // Eksekusi data untuk tabel dengan paginasi
        $orders = $query->latest()->paginate(20)->withQueryString(); // withQueryString agar filter tidak hilang saat pindah halaman

        return view('reports.index', compact('orders', 'totalRevenue', 'startDate', 'endDate'));
    }
}