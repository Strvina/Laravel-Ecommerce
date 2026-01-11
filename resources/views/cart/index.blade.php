@extends('layouts.app')

@section('title', 'Your Cart')

@section('content')

<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-8">🛒 Your Cart</h1>

    @if($cartItems->isEmpty())
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6 text-center">
            <p class="text-blue-800 dark:text-blue-300 text-lg">Your cart is empty. <a href="{{ route('kuces.index') }}" class="font-semibold hover:underline">Continue shopping</a></p>
        </div>
    @else
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Dog</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Price</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Qty</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Subtotal</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-900 dark:text-white">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($cartItems as $item)
                    <tr id="cart-row-{{ $item->id }}" class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <img src="{{ asset('images/' . $item->kuce->image) }}" alt="{{ $item->kuce->name }}"
                                     class="w-16 h-16 rounded-lg object-cover">
                                <a href="{{ route('kuces.show', $item->kuce->id) }}" class="font-semibold text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">
                                    {{ $item->kuce->name }}
                                </a>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-700 dark:text-gray-300">€{{ $item->kuce->price }}</td>
                        <td class="px-6 py-4">
                            <input
                                type="number"
                                class="form-input cart-quantity w-16 px-2 py-1 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white"
                                value="{{ $item->quantity }}"
                                min="1"
                                data-id="{{ $item->id }}"
                            >
                        </td>
                        <td class="px-6 py-4 item-subtotal text-gray-900 dark:text-white font-semibold" id="subtotal-{{ $item->id }}">
                            €{{ $item->kuce->price * $item->quantity }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition remove-item" data-id="{{ $item->id }}">
                                Remove
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total and Checkout -->
        <div class="mt-8 bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
            <div class="flex justify-end items-end gap-6">
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Total</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">€<span id="cartTotal">{{ $total }}</span></p>
                </div>
                <button class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    Proceed to Checkout
                </button>
            </div>
        </div>
    @endif
</div>

@endsection

@section('scripts')
<script src="{{ asset('js/cart-quantity.js') }}"></script>
<script src="{{ asset('js/cart-remove.js') }}"></script>
@endsection
