@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-semibold text-gray-800">Laporan Penjualan</h2>
    <p class="text-gray-500 text-sm mt-1">Pantau riwayat transaksi dan pendapatan kasir.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    
    <div class="md:col-span-2 bg-white rounded-lg shadow p-6 border-t-4 border-blue-500">
        <form action="{{ route('reports.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="w-full">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Awal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="w-full">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="w-full md:w-auto flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-medium w-full md:w-auto">
                    Filter Data
                </button>
                <a href="{{ route('reports.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition text-center w-full md:w-auto">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-500 flex flex-col justify-center">
        <h3 class="text-gray-500 text-sm font-medium">Total Pendapatan (Success)</h3>
        <p class="text-3xl font-bold text-gray-800 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <span class="text-xs text-green-600 mt-1 font-medium bg-green-100 w-fit px-2 py-1 rounded">Periode Terpilih</span>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
        <h3 class="text-lg font-medium text-gray-800">Riwayat Transaksi</h3>
        <span class="text-sm text-gray-500">Total Data: {{ $orders->total() }} transaksi</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-700 text-sm border-b-2">
                    <th class="px-6 py-3">Waktu Transaksi</th>
                    <th class="px-6 py-3">No. Order</th>
                    <th class="px-6 py-3">Kasir</th>
                    <th class="px-6 py-3">Metode</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Total Belanja</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 font-mono font-bold text-gray-700">{{ $order->order_number }}</td>
                    <td class="px-6 py-4">{{ $order->user->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-gray-100 rounded text-xs font-medium">{{ $order->payment_method }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($order->status === 'success')
                            <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-bold">Success</span>
                        @elseif($order->status === 'pending')
                            <span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs font-bold">Pending</span>
                        @else
                            <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs font-bold">Cancelled</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right font-bold {{ $order->status === 'success' ? 'text-green-600' : 'text-gray-500' }}">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('pos.receipt', $order->id) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium text-xs underline">
                            Lihat Struk
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Tidak ada transaksi pada rentang tanggal ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        {{ $orders->links() }}
    </div>
</div>
@endsection