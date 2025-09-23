<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur #{{ $order->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 30px;
            border-bottom: 2px solid #3B82F6;
            padding-bottom: 20px;
        }
        
        .company-info {
            flex: 1;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #3B82F6;
            margin: 0;
        }
        
        .company-details {
            color: #666;
            margin-top: 5px;
        }
        
        .invoice-info {
            text-align: right;
            flex: 1;
        }
        
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #1F2937;
            margin: 0;
        }
        
        .invoice-details {
            margin-top: 10px;
        }
        
        .invoice-details div {
            margin: 2px 0;
        }
        
        .billing-section {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
        }
        
        .billing-info, .shipping-info {
            flex: 1;
            margin-right: 20px;
        }
        
        .billing-info:last-child, .shipping-info:last-child {
            margin-right: 0;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1F2937;
            margin-bottom: 10px;
            border-bottom: 1px solid #E5E7EB;
            padding-bottom: 5px;
        }
        
        .info-content {
            color: #666;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: white;
        }
        
        .items-table th {
            background-color: #F3F4F6;
            color: #1F2937;
            font-weight: bold;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #E5E7EB;
        }
        
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #F3F4F6;
        }
        
        .items-table .text-center {
            text-align: center;
        }
        
        .items-table .text-right {
            text-align: right;
        }
        
        .summary-table {
            width: 100%;
            max-width: 400px;
            margin-left: auto;
            margin-top: 20px;
        }
        
        .summary-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #F3F4F6;
        }
        
        .summary-table .total {
            border-top: 2px solid #E5E7EB;
            border-bottom: 2px solid #E5E7EB;
            font-weight: bold;
            font-size: 16px;
        }
        
        .summary-table .label {
            text-align: left;
            color: #666;
        }
        
        .summary-table .amount {
            text-align: right;
            color: #1F2937;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pending {
            background-color: #FEF3C7;
            color: #92400E;
        }
        
        .status-processing {
            background-color: #DBEAFE;
            color: #1E40AF;
        }
        
        .status-completed {
            background-color: #D1FAE5;
            color: #065F46;
        }
        
        .status-cancelled {
            background-color: #FEE2E2;
            color: #991B1B;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="company-info">
                <h1 class="company-name">Toko E-Commerce</h1>
                <div class="company-details">
                    <div>Jl. Bisnis Raya No. 123</div>
                    <div>Jakarta, DKI Jakarta 12345</div>
                    <div>Telepon: (021) 123-4567</div>
                    <div>Email: info@tokoecommerce.com</div>
                </div>
            </div>
            <div class="invoice-info">
                <h1 class="invoice-title">FAKTUR</h1>
                <div class="invoice-details">
                    <div><strong>#{{ $order->id }}</strong></div>
                    <div>Tanggal: {{ $order->created_at->format('d M Y') }}</div>
                    <div>Jatuh Tempo: {{ $order->created_at->addDays(30)->format('d M Y') }}</div>
                    <div>
                        Status: 
                        @php
                            $statusClass = 'status-' . $order->status;
                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'processing' => 'Diproses', 
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan'
                            ];
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Billing Information -->
        <div class="billing-section">
            <div class="billing-info">
                <div class="section-title">Tagihan Kepada:</div>
                <div class="info-content">
                    <div><strong>{{ $order->user->name }}</strong></div>
                    <div>{{ $order->user->email }}</div>
                    @if(isset($order->shipping_address))
                        <div>{{ $order->shipping_address }}</div>
                    @endif
                </div>
            </div>
            <div class="shipping-info">
                <div class="section-title">Metode Pembayaran:</div>
                <div class="info-content">
                    @php
                        $paymentMethods = [
                            'credit_card' => 'Kartu Kredit',
                            'bank_transfer' => 'Transfer Bank',
                            'cash_on_delivery' => 'Bayar di Tempat'
                        ];
                    @endphp
                    <div>{{ $paymentMethods[$order->payment_method ?? 'cash_on_delivery'] ?? 'Belum Ditentukan' }}</div>
                    <div>Status: 
                        @if($order->status === 'completed')
                            Lunas
                        @elseif($order->status === 'cancelled') 
                            Dibatalkan
                        @else
                            Belum Lunas
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Produk</th>
                    <th style="width: 15%;" class="text-center">Jumlah</th>
                    <th style="width: 17.5%;" class="text-right">Harga Satuan</th>
                    <th style="width: 17.5%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                    <tr>
                        <td>
                            <div><strong>{{ $item->product ? $item->product->name : 'Produk tidak ditemukan' }}</strong></div>
                            @if($item->product && $item->product->description)
                                <div style="color: #666; font-size: 12px;">{{ Str::limit($item->product->description, 50) }}</div>
                            @endif
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Order Summary -->
        <table class="summary-table">
            @php
                $subtotal = $order->orderItems->sum(function($item) { 
                    return $item->price * $item->quantity; 
                });
                $shipping = 0; // Free shipping
                $tax = $subtotal * 0.1; // 10% tax
                $total = $order->total_price;
            @endphp
            <tr>
                <td class="label">Subtotal:</td>
                <td class="amount">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Ongkos Kirim:</td>
                <td class="amount">{{ $shipping > 0 ? 'Rp ' . number_format($shipping, 0, ',', '.') : 'Gratis' }}</td>
            </tr>
            <tr>
                <td class="label">Pajak (10%):</td>
                <td class="amount">Rp {{ number_format($tax, 0, ',', '.') }}</td>
            </tr>
            <tr class="total">
                <td class="label">Total:</td>
                <td class="amount">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </table>

        <!-- Notes -->
        @if(isset($order->notes) && $order->notes)
        <div style="margin-top: 30px;">
            <div class="section-title">Catatan:</div>
            <div class="info-content">{{ $order->notes }}</div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>Terima kasih atas kepercayaan Anda berbelanja dengan kami!</p>
            <p>Untuk pertanyaan mengenai faktur ini, silakan hubungi kami di info@tokoecommerce.com atau (021) 123-4567</p>
            <p style="margin-top: 20px; font-size: 10px;">
                Ini adalah faktur yang dibuat secara otomatis. Tidak diperlukan tanda tangan.
            </p>
        </div>
    </div>
</body>
</html>