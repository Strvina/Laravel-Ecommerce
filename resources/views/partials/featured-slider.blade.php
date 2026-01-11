@if($featured->count())
<div id="featuredCarousel" class="relative h-96 rounded-lg shadow-lg mb-8 overflow-hidden">
    <div class="relative w-full h-full">
        @foreach($featured as $key => $kuce)
            <div class="carousel-item absolute w-full h-full transition-opacity duration-500 {{ $key == 0 ? 'opacity-100' : 'opacity-0' }}" data-index="{{ $key }}">
                <img src="{{ asset('images/' . $kuce->image) }}"
                     class="w-full h-full object-cover"
                     alt="{{ $kuce->name }}">
                <div class="absolute inset-0 bg-black/40 flex items-end">
                    <div class="p-6 text-white w-full">
                        <h3 class="text-3xl font-bold mb-2">{{ $kuce->name }}</h3>
                        <p class="text-lg">{{ Str::limit($kuce->description, 60) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Navigation Buttons -->
    <button class="carousel-prev absolute left-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white p-2 rounded-full z-10" type="button">
        &#10094;
    </button>
    <button class="carousel-next absolute right-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white p-2 rounded-full z-10" type="button">
        &#10095;
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.getElementById('featuredCarousel');
    const items = carousel.querySelectorAll('.carousel-item');
    let currentIndex = 0;

    function showItem(index) {
        items.forEach(item => item.classList.add('opacity-0'));
        items[index].classList.remove('opacity-0');
    }

    carousel.querySelector('.carousel-prev').addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + items.length) % items.length;
        showItem(currentIndex);
    });

    carousel.querySelector('.carousel-next').addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % items.length;
        showItem(currentIndex);
    });

    // Auto-slide every 5 seconds
    setInterval(() => {
        currentIndex = (currentIndex + 1) % items.length;
        showItem(currentIndex);
    }, 5000);
});
</script>
@endif
