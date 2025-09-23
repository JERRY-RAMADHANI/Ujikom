<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }}</title>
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
            padding: 12px 8px;
            text-align: left;
            border: 1px solid #D1D5DB;
        }
        
        .items-table td {
            padding: 12px 8px;
            border: 1px solid #D1D5DB;
            color: #374151;
        }
        
        .items-table tr:nth-child(even) {
            background-color: #F9FAFB;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .summary-table {
            width: 300px;
            margin-left: auto;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .summary-table td {
            padding: 8px 12px;
            border: none;
        }
        
        .summary-table tr.total {
            border-top: 2px solid #3B82F6;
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
        
        .status-shipped {
            background-color: #E0E7FF;
            color: #3730A3;
        }
        
        .status-delivered {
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
                <h1 class="company-name">E-Commerce Store</h1>
                <div class="company-details">
                    <div>1234 Business Street</div>
                    <div>City, State 12345</div>
                    <div>Phone: (555) 123-4567</div>
                    <div>Email: info@ecommerce.com</div>
                </div>
            </div>
            <div class="invoice-info">
                <h1 class="invoice-title">INVOICE</h1>
                <div class="invoice-details">
                    <div><strong>#{{ $order->order_number }}</strong></div>
                    <div>Date: {{ $order->created_at->format('M d, Y') }}</div>
                    <div>Due Date: {{ $order->created_at->addDays(30)->format('M d, Y') }}</div>
                    <div>
                        Status: 
                        @php
                            $statusClass = 'status-' . $order->status;
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Billing Information -->
        <div class="billing-section">
            <div class="billing-info">
                <div class="section-title">Bill To:</div>
                <div class="info-content">
                    <div><strong>{{ $order->user->name }}</strong></div>
                    <div>{{ $order->user->email }}</div>
                    @if(isset($order->shipping_address['address']))
                        <div>{{ $order->shipping_address['first_name'] ?? '' }} {{ $order->shipping_address['last_name'] ?? '' }}</div>
                        <div>{{ $order->shipping_address['address'] ?? '' }}</div>
                        <div>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['postal_code'] ?? '' }}</div>
                        <div>Phone: {{ $order->shipping_address['phone'] ?? '' }}</div>
                    @endif
                </div>
            </div>
            <div class="shipping-info">
                <div class="section-title">Payment Method:</div>
                <div class="info-content">
                    <div>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</div>
                    <div>Status: {{ ucfirst($order->payment_status) }}</div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Product</th>
                    <th style="width: 15%;" class="text-center">Qty</th>
                    <th style="width: 17.5%;" class="text-right">Unit Price</th>
                    <th style="width: 17.5%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            <div><strong>{{ $item->product->name }}</strong></div>
                            <div style="color: #666; font-size: 12px;">{{ $item->product->category->name }}</div>
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-right">Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Order Summary -->
        <table class="summary-table">
            <tr>
                <td class="label">Subtotal:</td>
                <td class="amount">Rp{{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }), 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Pengiriman:</td>
                <td class="amount">Rp5.000</td>
            </tr>
            <tr>
                <td class="label">Pajak (11%):</td>
                <td class="amount">Rp{{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }) * 0.11, 0, ',', '.') }}</td>
            </tr>
            <tr class="total">
                <td class="label">Total:</td>
                <td class="amount">Rp{{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }) + 5000 + ($order->items->sum(function($item) { return $item->price * $item->quantity; }) * 0.11), 0, ',', '.') }}</td>
            </tr>
        </table>

        <!-- Notes -->
        @if($order->notes)
        <div style="margin-top: 30px;">
            <div class="section-title">Notes:</div>
            <div class="info-content">{{ $order->notes }}</div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your business!</p>
            <p>For questions about this invoice, please contact us at info@ecommerce.com or (555) 123-4567</p>
            <p style="margin-top: 20px; font-size: 10px;">
                This is a computer-generated invoice. No signature required.
            </p>
        </div>
    </div>
</body>
</html>