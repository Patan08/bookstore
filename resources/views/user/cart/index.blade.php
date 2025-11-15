@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 md:px-8">
    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg p-6 md:p-10">

        <h1 class="text-2xl font-bold mb-6 text-gray-800">🛒 Your Shopping Cart</h1>

        @if($cartItems->isEmpty())
            <div class="text-center py-20 text-gray-500">
                <p>Your cart is empty 😢</p>
                <a href="{{ route('user.books.index') }}" 
                   class="mt-3 inline-block bg-blue-500 text-white px-5 py-2 rounded-lg hover:bg-blue-600 transition">
                   Browse Books
                </a>
            </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b bg-gray-100 text-gray-700 text-sm">
                        <th class="p-3">Book</th>
                        <th class="p-3">Price</th>
                        <th class="p-3 text-center">Qty</th>
                        <th class="p-3 text-right">Subtotal</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cartItems as $item)
                        @php 
                            $subtotal = $item->book->price * $item->quantity; 
                            $total += $subtotal; 
                        @endphp
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 flex items-center space-x-3">
                                <img src="{{ asset('images/'.$item->book->cover_image) }}" 
                                     alt="{{ $item->book->title }}" 
                                     class="w-16 h-20 object-cover rounded-lg shadow-sm">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $item->book->title }}</p>
                                    <p class="text-sm text-gray-500">{{ $item->book->author }}</p>
                                </div>
                            </td>
                            <td class="p-3 text-gray-700">${{ number_format($item->book->price, 2) }}</td>
                            <td class="p-3 text-center text-gray-700">{{ $item->quantity }}</td>
                            <td class="p-3 text-right font-medium text-gray-800">${{ number_format($subtotal, 2) }}</td>
                            <td class="p-3 text-center">
                                <form action="{{ route('user.cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-500 hover:text-red-700 text-sm font-semibold">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Checkout Section --}}
        <div class="mt-10 border-t pt-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Checkout Details</h2>

            <form action="{{ route('user.checkout.store') }}" method="POST" class="space-y-6">
                @csrf
                {{-- Address --}}
                <div>
                    <label class="block font-semibold text-gray-700 mb-2">Shipping Address</label>
                    <textarea name="address" rows="3" required
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Enter your delivery address..."></textarea>
                </div>

                {{-- Payment Method --}}
                <div>
                    <label class="block font-semibold text-gray-700 mb-2">Payment Method</label>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:border-blue-500 transition">
                            <input type="radio" name="payment_method" value="COD" checked class="mr-2 text-blue-600">
                            Cash on Delivery
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:border-blue-500 transition">
                            <input type="radio" name="payment_method" value="Bank Transfer" class="mr-2 text-blue-600">
                            Bank Transfer
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:border-blue-500 transition">
                            <input type="radio" name="payment_method" value="E-Wallet" class="mr-2 text-blue-600">
                            E-Wallet (OVO, GoPay, DANA)
                        </label>
                    </div>
                </div>

                {{-- Total & Buttons --}}
                <div class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
                    <div class="text-lg font-semibold text-gray-700">
                        Total: <span class="text-blue-600">${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('user.books.index') }}" 
                           class="px-5 py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-semibold transition">
                            ← Continue Shopping
                        </a>
                        <button type="submit" 
                                class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-blue-700 transition shadow-md">
                            Proceed to Checkout →
                        </button>
                    </div>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
