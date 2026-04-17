<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Data dummy untuk sementara sebelum kita query database
        $data = [
            'total_revenue' => 4500000,
            'total_transactions' => 32,
            'active_products' => 124,
            'recent_orders' => [
                ['id' => 'ORD-001', 'total' => 150000, 'status' => 'success', 'time' => '10:30'],
                ['id' => 'ORD-002', 'total' => 45000, 'status' => 'pending', 'time' => '10:45'],
                ['id' => 'ORD-003', 'total' => 85000, 'status' => 'success', 'time' => '11:05'],
            ]
        ];

        return view('dashboard.index', compact('data'));
    }
}