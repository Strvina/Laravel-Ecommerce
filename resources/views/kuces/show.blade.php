@extends('layouts.app')

@section('title', $kuce->name . ' - Dog Marketplace')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
        <!-- Image -->
        <div class="w-full h-96 overflow-hidden">
            <img src="{{ asset('images/' . $kuce->image) }}" alt="{{ $kuce->name }}" class="w-full h-full object-cover">
        </div>

        <!-- Content -->
        <div class="p-8">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">{{ $kuce->name }}</h1>

            <!-- Info Grid -->
            <div class="grid grid-cols-2 gap-4 mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Breed</p>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $kuce->breed }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Price</p>
                    <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">€{{ $kuce->price }}</p>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-8">
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $kuce->description }}</p>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button class="flex-1 px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition add-to-cart"
                        data-id="{{ $kuce->id }}"
                        data-url="{{ route('cart.add', $kuce->id) }}">
                    🛒 Add to Cart
                </button>
                <a href="{{ route('kuces.index') }}" class="flex-1 px-6 py-3 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition text-center">
                    ← Back to List
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('js/cart.js') }}"></script>
@endsection
