<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Gift Box</title>
    <!-- Load Tailwind CSS from CDN for modern styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom Tailwind Configuration */
        :root {
            font-family: 'Inter', sans-serif;
        }
        .container-xl {
            max-width: 1280px;
            margin: 0 auto;
        }
        /* Style for the Order Summary list to keep it clean */
        .order-summary li {
            @apply flex justify-between py-2 border-b border-gray-100 last:border-b-0;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#4f46e5', /* Indigo 600 */
                        'primary-dark': '#4338ca', /* Indigo 700 */
                        'bg-light': '#f9fafb', /* Gray 50 */
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-bg-light min-h-screen antialiased">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="container-xl p-4 flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-gray-900 flex items-center">
                <span class="mr-3 text-primary">🧾</span> Checkout
            </h1>
            <a href="#" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition duration-150 shadow-sm">
                ← Back to Cart
            </a>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="container-xl p-4 md:p-8 flex justify-center">

        <!-- Checkout Card (Large, Responsive Container) -->
        <section class="w-full lg:w-3/4 xl:w-2/3 bg-white p-6 md:p-10 rounded-2xl shadow-xl space-y-8">

            <h2 class="text-2xl font-semibold text-gray-800 border-b pb-4 mb-4">Complete Your Order</h2>

            <form id="checkout-form" class="space-y-6">
                <!-- Shipping Details Section -->
                <div class="space-y-4 p-4 border border-primary-dark/10 rounded-xl bg-indigo-50/50">
                    <h3 class="text-xl font-bold text-primary">1. Shipping Details</h3>

                    <label for="name" class="block text-sm font-medium text-gray-700 mt-4">Full Name:</label>
                    <input type="text" name="name" id="name" placeholder="John Doe" required
                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary transition duration-150">

                    <label for="address" class="block text-sm font-medium text-gray-700">Shipping Address:</label>
                    <textarea name="address" id="address" rows="3" placeholder="Apartment, Street, City, Zip Code" required
                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary transition duration-150"></textarea>

                    <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number:</label>
                    <input type="tel" name="phone" id="phone" placeholder="(123) 456-7890" required
                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary transition duration-150">
                </div>

                <!-- Payment Method Section -->
                <div class="space-y-4 p-4 border border-primary-dark/10 rounded-xl bg-indigo-50/50">
                    <h3 class="text-xl font-bold text-primary">2. Payment Method</h3>
                    <div class="payment-methods space-y-2">
                        <!-- Cash on Delivery -->
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg shadow-sm cursor-pointer hover:bg-primary/5 transition duration-150">
                            <input type="radio" name="payment_method" value="cod" checked class="h-4 w-4 text-primary focus:ring-primary border-gray-300">
                            <span class="ml-3 text-base font-medium text-gray-700">Cash on Delivery (COD)</span>
                        </label>
                        <!-- PayPal Mock -->
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg shadow-sm cursor-pointer hover:bg-primary/5 transition duration-150">
                            <input type="radio" name="payment_method" value="paypal" class="h-4 w-4 text-primary focus:ring-primary border-gray-300">
                            <span class="ml-3 text-base font-medium text-gray-700">PayPal / Credit Card</span>
                        </label>
                    </div>
                </div>

                <!-- Order Summary & Total Section -->
                <div class="space-y-4 p-4 border border-gray-200 rounded-xl shadow-inner bg-white">
                    <h3 class="text-xl font-bold text-gray-800">3. Order Summary</h3>

                    <ul id="order-summary-list" class="order-summary divide-y divide-gray-100">
                        <!-- Cart items will be injected here by JavaScript -->
                    </ul>

                    <div class="checkout-total pt-4 border-t border-gray-200">
                        <div class="flex justify-between items-center text-xl font-bold text-gray-900">
                            <h4>Total:</h4>
                            <span id="checkout-total-value" class="text-primary-dark"></span>
                        </div>
                    </div>
                </div>

                <!-- Confirmation Button -->
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-lg text-lg font-medium text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-200">
                    Confirm Order (Pay Now)
                </button>
            </form>
        </section>

        <!-- Message Modal (Replaces alert()) -->
        <div id="message-modal" class="fixed inset-0 bg-gray-600 bg-opacity-75 hidden items-center justify-center z-50">
            <div class="bg-white p-6 rounded-xl shadow-2xl max-w-sm w-full transform transition-all scale-100 duration-300">
                <h3 class="text-xl font-bold text-primary mb-3">Order Placed!</h3>
                <p class="text-gray-700" id="modal-message">Thank you for your purchase. Your order has been confirmed and details will be sent to your email.</p>
                <button onclick="document.getElementById('message-modal').classList.add('hidden')" class="mt-4 w-full py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">
                    Close
                </button>
            </div>
        </div>

    </main>

    <!-- JavaScript for Mock Data, Rendering, and Form Submission -->
    <script>
        // --- MOCK DATA (Simulating Laravel's $cart variable) ---
        const mockCart = [
            { id: 101, name: 'Velvet Sofa Set', quantity: 1, price: 45000.00 },
            { id: 205, name: 'Oak Dining Table', quantity: 1, price: 18500.00 },
            { id: 310, name: 'Minimalist Desk Lamp', quantity: 2, price: 1200.00 },
            { id: 404, name: 'Wool Area Rug (Gray)', quantity: 1, price: 5800.00 },
        ];

        // Helper function for currency formatting (Philippine Peso)
        const formatCurrency = (amount) => {
            return `₱${amount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',')}`;
        };

        // Function to render the cart summary
        function renderOrderSummary() {
            const list = document.getElementById('order-summary-list');
            let total = 0;
            list.innerHTML = ''; // Clear previous items

            mockCart.forEach(item => {
                const subtotal = item.price * item.quantity;
                total += subtotal;

                const listItem = document.createElement('li');
                listItem.innerHTML = `
                    <span class="text-gray-600">${item.name} <span class="text-xs text-gray-400">(x${item.quantity})</span></span>
                    <span class="font-semibold text-gray-800">${formatCurrency(subtotal)}</span>
                `;
                list.appendChild(listItem);
            });

            // Update the total display
            document.getElementById('checkout-total-value').textContent = formatCurrency(total);
        }

        // Handle form submission (MOCK - no actual payment processing)
        document.getElementById('checkout-form').addEventListener('submit', function(event) {
            event.preventDefault();
            const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;

            // Update modal message based on payment method
            let message = "Your order details have been saved.";
            if (selectedMethod === 'cod') {
                message = "Your **Cash on Delivery (COD)** order has been successfully placed. Please prepare the exact amount upon delivery.";
            } else {
                message = "Your **PayPal/Card** transaction is being processed. Thank you for your payment!";
            }

            document.getElementById('modal-message').innerHTML = message;

            // Show the modal instead of an alert
            document.getElementById('message-modal').classList.remove('hidden');
            document.getElementById('message-modal').classList.add('flex');

            // In a real application, you would send data to the server here:
            // fetch('/checkout/store', { method: 'POST', body: new FormData(this) })
            // .then(response => { /* handle server response */ });
        });

        // Run the rendering on page load
        window.onload = renderOrderSummary;
    </script>
</body>
</html>
