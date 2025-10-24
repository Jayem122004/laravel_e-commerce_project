<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders - Gift Box</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cream-white text-text-dark font-sans">

    <div class="container mx-auto px-6 py-12 max-w-6xl">
        <h1 class="text-4xl font-serif font-bold text-rose-blush mb-8 text-center">My Orders</h1>

        @if($orders->isEmpty())
            <p class="text-center text-gray-500 text-lg">You haven’t placed any orders yet.</p>
        @else
            <div class="overflow-x-auto bg-white rounded-2xl shadow-md border border-rose-blush/30">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-rose-blush/20">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Address</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Payment</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-rose-blush/10 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-700">#{{ $order->id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $order->created_at->format('F j, Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $order->address }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ ucfirst($order->payment_method) }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-rose-blush">₱{{ number_format($order->total, 2) }}</td>
                                <td class="px-6 py-4 text-sm font-semibold 
                                    {{ $order->status === 'Pending' ? 'text-yellow-600' : 
                                       ($order->status === 'Completed' ? 'text-green-600' : 'text-gray-600') }}">
                                    {{ ucfirst($order->status) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Back and Home Buttons -->
        <div class="flex justify-center gap-6 mt-10">
            
            <!-- 🌸 Enhanced Back Button -->

            <!-- 🏠 Home Button -->
            <a href="{{ route('dashboard') }}" 
               class="inline-flex items-center gap-2 bg-white text-rose-blush border-2 border-rose-blush px-8 py-3 rounded-full font-semibold shadow-sm hover:bg-rose-blush/10 hover:scale-105 hover:shadow-md transition-all duration-300">
                Back to Home
            </a>
        </div>
    </div>

</body>
</html>
