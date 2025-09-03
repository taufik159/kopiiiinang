<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan {{ $order->order_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .struk-container {
            max-width: 400px;
            margin: 20px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .struk-header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px dashed #ccc;
        }
        .struk-header img {
            max-height: 80px;
            margin-bottom: 10px;
        }
        .struk-header h2 {
            margin: 0;
            font-size: 1.8rem;
        }
        .struk-details {
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        .struk-items {
            padding: 20px 0;
            border-bottom: 2px dashed #ccc;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .item-name {
            flex-grow: 1;
        }
        .item-qty, .item-price {
            white-space: nowrap;
            margin-left: 15px;
        }
        .struk-total {
            padding-top: 20px;
            font-weight: 600;
        }
        .struk-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed #ccc;
            font-size: 0.9rem;
            color: #777;
        }
        .print-button-container {
            max-width: 400px;
            margin: 0 auto;
        }
        .print-button {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: #4e73df;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            margin-top: 10px;
            transition: background-color 0.2s;
        }
        .print-button:hover {
            background-color: #2e59d9;
        }
        @media print {
            body { background-color: #fff; padding: 0; }
            .struk-container { box-shadow: none; margin: 0; max-width: 100%; border-radius: 0; }
            .print-button-container { display: none; }
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <div class="struk-header">
            <img src="{{ asset('img/logo_kopinang-removebg-preview.png') }}" alt="Kopi Nang Logo">
            <h2>Kopi Nang!!</h2>
        </div>
        
        <div class="struk-details">
            <div class="detail-item">
                <span>No. Pesanan:</span>
                <strong>{{ $order->order_number }}</strong>
            </div>
            <div class="detail-item">
                <span>Nama:</span>
                <strong>{{ $order->customer_name }}</strong>
            </div>
            <div class="detail-item">
                <span>Tanggal:</span>
                <strong>{{ $order->created_at->format('d M Y, H:i') }} WITA</strong>
            </div>
        </div>

        <div class="struk-items">
            @foreach($order->details as $detail)
            <div class="item-row">
                <span class="item-name">{{ $detail->menuItem->name }}</span>
                <span class="item-qty">x{{ $detail->quantity }}</span>
                <span class="item-price">Rp{{ number_format($detail->price_at_order * $detail->quantity) }}</span>
            </div>
            @endforeach
        </div>
        
        <div class="struk-total">
            <div class="detail-item">
                <span>Total Belanja:</span>
                <h3>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</h3>
            </div>
            {{-- Menampilkan detail pembayaran jika ada (untuk pesanan dari kasir) --}}
            @if(isset($order->amount_paid))
            <div class="detail-item" style="margin-top: 15px;">
                <span>Uang Bayar:</span>
                <span>Rp{{ number_format($order->amount_paid, 0, ',', '.') }}</span>
            </div>
            <div class="detail-item">
                <span>Kembalian:</span>
                <strong>Rp{{ number_format($order->change_amount, 0, ',', '.') }}</strong>
            </div>
            @endif
        </div>

        <div class="struk-footer">
            <p>Terima kasih atas pesanan Anda!</p>
        </div>
    </div>

    <div class="print-button-container">
        <button class="print-button" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
    </div>
</body>
</html>

