<div class="bg-white rounded-lg shadow-xl p-6 flex flex-col items-center lg:h-full md:h-full">
    <img src="{{ $image ?? asset('images/default-menu.jpg') }}" alt="{{ $title ?? 'Signature Menu' }}" class="w-auto h-30 object-cover mb-4 rounded-lg">
    <div class="flex flex-col justify-end flex-1 w-full">
        <h3 class="text-xl font-semibold mb-2 text-gray-800 text-center">{{ $title ?? 'Signature Menu' }}</h3>
        <p class="text-gray-600 text-center mb-2">{{ $description ?? 'Deskripsi menu signature.' }}</p>
        <p class="text-gray-800 font-bold mt-2 text-center">{{ $price ?? 'Rp 0' }}</p>
        @if(!empty($link))
            <a href="{{ $link }}" class="mt-3 bg-primary text-white px-3 py-1 rounded hover:bg-primary-dark text-sm block mx-auto w-fit">Lihat Detail</a>
        @endif
    </div>
</div>
