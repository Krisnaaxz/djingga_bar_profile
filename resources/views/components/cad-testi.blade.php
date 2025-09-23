<div class="lg:w-80 flex-shrink-0 bg-white rounded-lg shadow-md p-6 border border-gray-100 hover:shadow-lg transition-shadow duration-300">
    <!-- Quote Icon -->
    <div class="flex justify-center mb-4">
        <svg class="w-8 h-8 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,17H17L19,13V7H13V13H16M6,17H9L11,13V7H5V13H8L6,17Z"/>
        </svg>
    </div>

    <!-- Testimonial Content -->
    <div class="">
        <blockquote class="text-gray-700 italic mb-4 leading-relaxed h-20 overflow-hidden">
            "{{ $description ?? 'Deskripsi testimoni di sini. Lorem ipsum dolor sit amet, consectetur adipiscing elit.' }}"
        </blockquote>

        <!-- Author -->
        <div class="border-t pt-4">
            <p class="font-semibold text-gray-900">{{ $author ?? 'Nama Pembuat' }}</p>
        </div>
    </div>
</div>
