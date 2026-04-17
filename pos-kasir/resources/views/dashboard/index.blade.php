@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-semibold text-gray-800">Dashboard Overview</h2>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <h3 class="text-gray-500 text-sm font-medium">Total Pendapatan Hari Ini</h3>
        <p class="text-3xl font-bold text-gray-800 mt-2">Rp {{ number_format($data['total_revenue'], 0, ',', '.') }}</p>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <h3 class="text-gray-500 text-sm font-medium">Transaksi Hari Ini</h3>
        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $data['total_transactions'] }} <span class="text-sm font-normal text-gray-500">Orders</span></p>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
        <h3 class="text-gray-500 text-sm font-medium">Jumlah Barang Aktif</h3>
        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $data['active_products'] }} <span class="text-sm font-normal text-gray-500">Items</span></p>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-800">Transaksi Terakhir Hari Ini</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-700 text-sm">
                    <th class="px-6 py-3 border-b">ID Order</th>
                    <th class="px-6 py-3 border-b">Waktu</th>
                    <th class="px-6 py-3 border-b">Total Belanja</th>
                    <th class="px-6 py-3 border-b">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($data['recent_orders'] as $order)
                <tr class="hover:bg-gray-50 border-b">
                    <td class="px-6 py-4 font-medium text-blue-600">{{ $order['id'] }}</td>
                    <td class="px-6 py-4">{{ $order['time'] }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($order['total'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($order['status'] == 'success')
                            <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-semibold">Success</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs font-semibold">Pending</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection