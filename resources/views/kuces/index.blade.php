@extends('layouts.app')

@section('title', 'Dog Marketplace')

@section('content')

<!-- Featured Slider -->
@include('partials.featured-slider')

<!-- Filter & Search Form -->
<div class="mb-8 p-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
    @include('partials.kuce-filter-form', [
        'breed' => request('breed'),
        'featured' => request('featured'),
        'price_min' => request('price_min'),
        'price_max' => request('price_max'),
        'sort' => request('sort')
    ])
</div>

<!-- Loader -->
<div id="loader" class="fixed inset-0 flex items-center justify-center bg-black/30 hidden z-50 pointer-events-auto">
    <div class="flex space-x-2">
        <span class="loader-dot w-3 h-3 bg-blue-600 rounded-full animate-bounce"></span>
        <span class="loader-dot w-3 h-3 bg-blue-600 rounded-full animate-bounce" style="animation-delay: 0.15s"></span>
        <span class="loader-dot w-3 h-3 bg-blue-600 rounded-full animate-bounce" style="animation-delay: 0.3s"></span>
    </div>
</div>
<!-- Dogs Grid -->
<div id="kuceGrid">
    @include('partials.kuce-grid', ['kuces'=>$kuces])
</div>

@endsection

@section('scripts')
<script src="{{ asset('js/utils/debounce.js') }}"></script>
<script src="{{ asset('js/kuce-search.js') }}"></script>
<script src="{{ asset('js/kuce-filter.js') }}"></script>
<script src="{{ asset('js/cart-toast.js') }}"></script>
@endsection
