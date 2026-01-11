<form id="filterForm" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
    <input type="text" name="breed" placeholder="Search by breed"
           class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none"
           value="{{ $breed ?? '' }}">

    <select name="featured" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none">
        <option value="">All</option>
        <option value="1" {{ ($featured ?? '')=='1'?'selected':'' }}>Featured</option>
    </select>

    <input type="number" name="price_min" placeholder="Min Price"
           class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none"
           value="{{ $price_min ?? '' }}">

    <input type="number" name="price_max" placeholder="Max Price"
           class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none"
           value="{{ $price_max ?? '' }}">

    <select name="sort" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none">
        <option value="">Sort by</option>
        <option value="price_asc" {{ ($sort ?? '')=='price_asc'?'selected':'' }}>Price Low → High</option>
        <option value="price_desc" {{ ($sort ?? '')=='price_desc'?'selected':'' }}>Price High → Low</option>
    </select>

    <button type="button" id="resetFilters" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition font-semibold">
        ✖ Reset
    </button>
</form>
