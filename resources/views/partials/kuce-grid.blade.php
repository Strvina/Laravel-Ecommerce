<pre>
{{ get_class($kuces) }}
{{ $kuces->count() }}
</pre>

@if($kuces->count())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($kuces as $kuce)
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md hover:shadow-lg transition overflow-hidden relative group">
                <!-- Featured Badge -->
                @if($kuce->is_featured)
                    <span class="absolute top-3 right-3 bg-yellow-500 text-gray-900 px-3 py-1 rounded-full text-sm font-semibold z-10">
                        ⭐ Featured
                    </span>
                @endif

                <!-- Image -->
                <div class="w-full h-48 overflow-hidden bg-gray-200 dark:bg-gray-700">
                    <img src="{{ asset('images/' . $kuce->image) }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                         alt="{{ $kuce->name }}">
                </div>

                <!-- Content -->
                <div class="p-5 flex flex-col">

                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3">{{ $kuce->name }}</h3>

                    <div class="space-y-2 mb-4 text-sm text-gray-600 dark:text-gray-400">
                        <p><span class="font-semibold">Breed:</span> {{ $kuce->breed }}</p>
                        <p><span class="font-semibold">Price:</span> <span class="text-lg font-bold text-blue-600 dark:text-blue-400">€{{ $kuce->price }}</span></p>
                    </div>

                    <p class="text-gray-700 dark:text-gray-300 text-sm mb-4 flex-grow">{{ Str::limit($kuce->description, 80) }}</p>

                    <!-- Buttons -->
                    <div class="flex gap-2">
                        <a href="{{ route('kuces.show', $kuce->id) }}"
                           class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition text-center text-sm font-semibold">
                            View Details
                        </a>
                        <button class="flex-1 px-3 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm font-semibold add-to-cart"
        data-id="{{ $kuce->id }}"
        data-name="{{ $kuce->name }}"
        data-image="{{ $kuce->image }}"
        data-loggedin="{{ auth()->check() ? 'true' : 'false' }}"
        data-url="{{ route('cart.add', $kuce->id) }}">
    🛒 Add
</button>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        {{ $kuces->withQueryString()->links() }}
    </div>
@else
    <!-- No Results -->
    <div class="text-center py-12">
        <p class="text-4xl mb-4">😕</p>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">No results found</h3>
        <p class="text-gray-600 dark:text-gray-400">
            Try adjusting your filters or <a href="{{ route('kuces.index') }}" class="text-blue-600 dark:text-blue-400 font-semibold hover:underline">reset them</a>.
        </p>
    </div>
@endif
