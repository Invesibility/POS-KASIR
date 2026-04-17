<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $order->order_number }}</title>
    <style>
       
        @page {
            margin: 0;
            size: 58mm auto;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 10px;
            width: 58mm;
            box-sizing: border-box;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .border-top { border-top: 1px dashed #000; margin-top: 5px; padding-top: 5px; }
        .border-bottom { border-bottom: 1px dashed #000; margin-bottom: 5px; padding-bottom: 5px; }
        table { w-full: 100%; width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }
        .item-name { display: block; font-size: 11px; }
        .mb-2 { margin-bottom: 10px; }
        
        
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print mb-2 text-center">
        <a href="{{ route('pos.index') }}" style="padding: 8px 15px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 5px; font-family: sans-serif;">&larr; Kembali ke Kasir</a>
        <button onclick="window.print()" style="padding: 8px 15px; background: #16a34a; color: #fff; border: none; border-radius: 5px; font-family: sans-serif; cursor: pointer;">Cetak Ulang</button>
    </div>

    <div class="text-center font-bold" style="font-size: 16px;">WAROENG SUNDA</div>
    <div class="text-center" style="font-size: 10px;">Jl. Raya Kuliner No. 123, Kota</div>
    <div class="text-center mb-2" style="font-size: 10px;">Telp: 08123456789</div>

    <div class="border-top border-bottom" style="font-size: 10px;">
        <div>No  : {{ $order->order_number }}</div>
        <div>Tgl : {{ $order->created_at->format('d/m/Y H:i') }}</div>
        <div>Ksr : {{ $order->user->name }}</div>
    </div>

    @if($order->status == 'pending')
        <div class="text-center font-bold mb-2" style="font-size: 14px;">-- BILL PENDING --</div>
    @endif

    <table style="font-size: 11px;">
        @foreach($order->orderItems as $item)
        <tr>
            <td colspan="3"><span class="item-name">{{ $item->product ? $item->product->name : 'Produk Dihapus' }}</span></td>
        </tr>
        <tr>
            <td>{{ $item->quantity }}x</td>
            <td>{{ number_format($item->price, 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="border-top">
        <table style="font-size: 11px; margin-top: 5px;">
            <tr class="font-bold">
                <td>Total:</td>
                <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            @if($order->status == 'success')
            <tr>
                <td>Tunai:</td>
                <td class="text-right">Rp {{ number_format($order->tendered_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembali:</td>
                <td class="text-right">Rp {{ number_format($order->change_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="text-center border-top" style="font-size: 10px; margin-top: 10px;">
        @if($order->status == 'success')
            Terima kasih atas kunjungan Anda!
        @else
            Silakan bayar di kasir.
        @endif
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>