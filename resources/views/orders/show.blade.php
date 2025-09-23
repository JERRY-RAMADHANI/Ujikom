@extends('layouts.public')

@section('title', 'Order #' . $order->order_number)

@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="sm:flex sm:items-center sm:justify-between">
            <div class="sm:flex-auto">
                <h1 class="text-3xl font-extrabold text-gray-900">Order #{{ $order->order_number }}</h1>
                <p class="mt-2 text-sm text-gray-700">
                    Order placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}
                </p>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <a href="{{ route('customer.orders.index') }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    ← Back to Orders
                </a>
            </div>
        </div>

        <div class="mt-8 lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start xl:gap-x-16">
            <!-- Order Details -->
            <section aria-labelledby="cart-heading" class="lg:col-span-7">
                <!-- Order Status -->
                <div class="bg-gray-50 px-4 py-6 sm:px-6 lg:px-8 rounded-lg">
                    <h2 class="text-lg font-medium text-gray-900">Order Status</h2>
                    <div class="mt-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'processing' => 'bg-blue-100 text-blue-800',
                                'shipped' => 'bg-indigo-100 text-indigo-800',
                                'delivered' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                        @endphp
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <!-- Order Progress -->
                    <div class="mt-6">
                        <div class="flow-root">
                            <ul role="list" class="-mb-8">
                                @php
                                    $statuses = ['pending', 'processing', 'shipped', 'delivered'];
                                    $currentStatusIndex = array_search($order->status, $statuses);
                                @endphp
                                @foreach($statuses as $index => $status)
                                    <li>
                                        <div class="relative pb-8">
                                            @if(!$loop->last)
                                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 {{ $index < $currentStatusIndex ? 'bg-indigo-600' : 'bg-gray-300' }}" aria-hidden="true"></span>
                                            @endif
                                            <div class="relative flex space-x-3">
                                                <div>
                                                    @if($index <= $currentStatusIndex)
                                                        <span class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center ring-8 ring-white">
                                                            <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                            </svg>
                                                        </span>
                                                    @else
                                                        <span class="h-8 w-8 rounded-full bg-white border-2 border-gray-300 flex items-center justify-center"></span>
                                                    @endif
                                                </div>
                                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                                    <div>
                                                        <p class="text-sm text-gray-500">{{ ucfirst($status) }}</p>
                                                    </div>
                                                    @if($index <= $currentStatusIndex)
                                                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                                            @if($status === $order->status)
                                                                {{ $order->updated_at->format('M d, Y') }}
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="mt-8">
                    <h2 class="text-lg font-medium text-gray-900">Order Items</h2>
                    <ul role="list" class="mt-6 border-t border-gray-200 divide-y divide-gray-200">
                        @foreach($order->items as $item)
                            <li class="py-6 flex">
                                <div class="flex-shrink-0 w-24 h-24 border border-gray-200 rounded-md overflow-hidden">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-center object-cover">
                                    @else
                                        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                            <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="ml-4 flex-1 flex flex-col">
                                    <div>
                                        <div class="flex justify-between text-base font-medium text-gray-900">
                                            <h3>
                                                <a href="{{ route('products.show', $item->product) }}" class="hover:text-gray-700">{{ $item->product->name }}</a>
                                            </h3>
                                            <p class="ml-4">Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500">{{ $item->product->category->name }}</p>
                                        <p class="mt-1 text-sm text-gray-600">Harga satuan: Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex-1 flex items-end justify-between text-sm">
                                        <p class="text-gray-500">Qty: {{ $item->quantity }}</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <!-- Order Summary -->
            <section aria-labelledby="summary-heading" class="mt-16 bg-gray-50 rounded-lg px-4 py-6 sm:p-6 lg:p-8 lg:mt-0 lg:col-span-5">
                <h2 id="summary-heading" class="text-lg font-medium text-gray-900">Order Summary</h2>

                <dl class="mt-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-gray-600">Subtotal</dt>
                        <dd class="text-sm font-medium text-gray-900">Rp{{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }), 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-gray-600">Pengiriman</dt>
                        <dd class="text-sm font-medium text-gray-900">Rp5.000</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-gray-600">Pajak</dt>
                        <dd class="text-sm font-medium text-gray-900">Rp{{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }) * 0.11, 0, ',', '.') }}</dd>
                    </div>
                    <div class="border-t border-gray-200 pt-4 flex items-center justify-between">
                        <dt class="text-base font-medium text-gray-900">Total Pesanan</dt>
                        <dd class="text-base font-medium text-gray-900">Rp{{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }) + 5000 + ($order->items->sum(function($item) { return $item->price * $item->quantity; }) * 0.11), 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <!-- Shipping Information -->
                <div class="mt-8 border-t border-gray-200 pt-8">
                    <h3 class="text-sm font-medium text-gray-900">Informasi Pengiriman</h3>
                    <div class="mt-4 text-sm text-gray-600">
                        <p>{{ $order->shipping_address['first_name'] ?? '' }} {{ $order->shipping_address['last_name'] ?? '' }}</p>
                        <p>{{ $order->shipping_address['address'] ?? '' }}</p>
                        <p>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['postal_code'] ?? '' }}</p>
                        <p class="mt-2">Phone: {{ $order->shipping_address['phone'] ?? '' }}</p>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="mt-8 border-t border-gray-200 pt-8">
                    <h3 class="text-sm font-medium text-gray-900">Payment Information</h3>
                    <div class="mt-4 text-sm text-gray-600">
                        <p>Method: {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                        <p>Status: 
                            @if($order->payment_status === 'paid')
                                <span class="text-green-600">Paid</span>
                            @elseif($order->payment_status === 'pending')
                                <span class="text-yellow-600">Pending</span>
                            @else
                                <span class="text-red-600">{{ ucfirst($order->payment_status) }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Order Notes -->
                @if($order->notes)
                <div class="mt-8 border-t border-gray-200 pt-8">
                    <h3 class="text-sm font-medium text-gray-900">Order Notes</h3>
                    <div class="mt-4 text-sm text-gray-600">
                        <p>{{ $order->notes }}</p>
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="mt-8 border-t border-gray-200 pt-8">
                    @if($order->status === 'pending')
                        <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" class="mb-4">
                            @csrf
                            @method('PUT')
                            <button type="submit" onclick="return confirm('Are you sure you want to cancel this order?')" class="w-full bg-red-600 border border-transparent rounded-md shadow-sm py-2 px-4 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                Cancel Order
                            </button>
                        </form>
                    @endif
                    
                    @if(in_array($order->status, ['delivered']))
                        <a href="{{ route('customer.orders.invoice', $order) }}" class="w-full bg-indigo-600 border border-transparent rounded-md shadow-sm py-2 px-4 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 text-center block">
                            Download Invoice
                        </a>
                    @endif
                </div>
            </section>
        </div>
    </div>
</div>
@endsection