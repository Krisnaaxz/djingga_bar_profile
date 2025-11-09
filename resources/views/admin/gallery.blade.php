{{-- resources/views/admin/gallery.blade.php --}}
<x-app-layout>
    <x-slot name="title">Gallery</x-slot>
    <x-slot name="header">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gallery Management') }}
            </h2>
            <button onclick="openModal('create')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add New Gallery Item
            </button>
        </div>
    </x-slot>

    <!-- Success & Error Notifications -->
    @if(session('success'))
        <div id="successNotification" class="fixed top-4 right-4 z-50 max-w-md animate-slide-in">
            <div class="bg-white rounded-lg shadow-lg border-l-4 border-green-500 p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-gray-900">Success!</p>
                        <p class="mt-1 text-sm text-gray-600">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div id="errorNotification" class="fixed top-4 right-4 z-50 max-w-md animate-slide-in">
            <div class="bg-white rounded-lg shadow-lg border-l-4 border-red-500 p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-gray-900">Error!</p>
                        <ul class="mt-1 text-sm text-gray-600 list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Header Stats -->
                    <div class="mb-6 bg-gradient-to-r from-blue-50 to-pink-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Total Gallery Items</h3>
                                <p class="text-3xl font-bold text-blue-600">{{ $galleries->count() }}</p>
                            </div>
                            <div class="text-blue-500">
                                <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Gallery Grid -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Gallery Items</h3>
                        </div>

                        @if($galleries->count() > 0)
                        <div class="p-6 flex">
                            <div class="flex grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8 max-w-6xl">
                                @foreach($galleries as $gallery)
                                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 group hover:shadow-lg transition-shadow duration-300" data-gallery-id="{{ $gallery->id }}">
                                    <!-- Image -->
                                    <div class="relative h-48 bg-gray-100">
                                        @if($gallery->image)
                                            <img src="{{ $gallery->image }}"
                                                alt="{{ $gallery->title ?: 'Gallery Item' }}"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                onload="this.style.display='block'; this.nextElementSibling.style.display='none';">
                                            <div class="w-full h-full bg-gradient-to-br from-blue-400 to-pink-400 items-center justify-center">
                                                <div class="text-center text-white">
                                                    <svg class="w-12 h-12 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                                    </svg>
                                                    <p class="text-sm font-medium">Loading Image...</p>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-blue-400 to-pink-400 flex items-center justify-center">
                                                <div class="text-center text-white">
                                                    <svg class="w-12 h-12 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                                    </svg>
                                                    <p class="text-sm font-medium">No Image</p>
                                                </div>
                                            </div>
                                        @endif
                                        <!-- Status Badge -->
                                        <div class="absolute top-2 left-2">
                                            @if($gallery->isActive ?? true)
                                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Active</span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs font-medium rounded-full">Inactive</span>
                                            @endif
                                        </div>

                                        <!-- Actions Overlay -->
                                        <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                            <div class="flex space-x-1">
                                                <button onclick="editGallery({{ $gallery->id }})"
                                                        class="p-2 bg-white bg-opacity-90 rounded-full text-indigo-600 hover:bg-indigo-600 hover:text-white transition-colors duration-200">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>
                                                <button onclick="deleteGallery({{ $gallery->id }})"
                                                        class="p-2 bg-white bg-opacity-90 rounded-full text-red-600 hover:bg-red-600 hover:text-white transition-colors duration-200">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Content -->
                                    <div class="p-4">
                                        <h4 class="font-semibold text-gray-900 mb-2 truncate">{{ $gallery->title ?: 'Untitled Gallery Item' }}</h4>

                                        <!-- Instagram Link -->
                                        <div class="flex items-center justify-between">
                                            <a href="{{ $gallery->url }}" target="_blank"
                                               class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 transition-colors duration-200">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                                </svg>
                                                Instagram
                                            </a>
                                            <span class="text-xs text-gray-500">{{ $gallery->created_at->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @else
                        <div class="px-6 py-8 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No gallery items found</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by adding your first Instagram content.</p>
                            <div class="mt-6">
                                <button onclick="openModal('create')" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    Add gallery item
                                </button>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Create/Edit -->
    <div id="galleryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="galleryForm" method="POST" action="{{ route('gallery.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modalTitle">
                                    Add New Gallery Item
                                </h3>

                                <input type="hidden" id="galleryId" name="id">

                                <div class="space-y-4">
                                    <div>
                                        <label for="galleryTitle" class="block text-sm font-medium text-gray-700 mb-2">
                                            Title <span class="text-red-600">*</span>
                                        </label>
                                        <input type="text" id="galleryTitle" name="title" required
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="Enter gallery item title">
                                    </div>

                                    <div>
                                        <label for="galleryUrl" class="block text-sm font-medium text-gray-700 mb-2">
                                            Instagram Post URL <span class="text-red-600">*</span>
                                        </label>
                                        <input type="url" id="galleryUrl" name="url" required
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="https://www.instagram.com/p/...">
                                        <p class="mt-1 text-xs text-gray-500">Link ke Instagram post asli</p>
                                    </div>

                                    <div>
                                        <label for="galleryImage" class="block text-sm font-medium text-gray-700 mb-2">
                                            Preview Image <span id="imageRequiredLabel" class="text-red-600">*</span>
                                        </label>
                                        <input type="file" id="galleryImage" name="image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <p class="mt-1 text-xs text-gray-500">Upload foto preview (max 5MB). Format: JPEG, PNG, GIF, WebP</p>

                                        <!-- Image Preview -->
                                        <div id="imagePreviewContainer" class="mt-3 hidden">
                                            <img id="imagePreview" src="" alt="Preview" class="max-w-full h-48 rounded-lg border border-gray-300 object-cover">
                                            <button type="button" onclick="clearImagePreview()" class="mt-2 text-sm text-red-600 hover:text-red-800">
                                                Remove image
                                            </button>
                                        </div>

                                        <!-- Existing Image Display (for edit mode) -->
                                        <div id="existingImageContainer" class="mt-3 hidden">
                                            <p class="text-xs text-gray-600 mb-2">Current image:</p>
                                            <img id="existingImage" src="" alt="Current" class="max-w-full h-48 rounded-lg border border-gray-300 object-cover">
                                            <p class="mt-2 text-xs text-gray-500">Upload new image to replace</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center">
                                        <input type="checkbox" id="galleryIsActive" name="isActive" checked
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                        <label for="galleryIsActive" class="ml-2 block text-sm text-gray-900">
                                            Active (visible on website)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Save Gallery Item
                        </button>
                        <button type="button" onclick="closeModal()"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <script>
        // Add CSRF token meta if not exists
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = '{{ csrf_token() }}';
            document.head.appendChild(meta);
        }

        function openModal(mode, galleryId = null) {
            document.getElementById('galleryModal').classList.remove('hidden');

            if (mode === 'create') {
                document.getElementById('modalTitle').textContent = 'Add New Gallery Item';
                document.getElementById('galleryForm').reset();
                document.getElementById('galleryId').value = '';
                document.getElementById('galleryForm').action = '{{ route("gallery.store") }}';
                document.getElementById('galleryIsActive').checked = true;

                // Reset image preview
                clearImagePreview();
                document.getElementById('existingImageContainer').classList.add('hidden');
                document.getElementById('imageRequiredLabel').classList.remove('hidden');
                document.getElementById('galleryImage').required = true;

                const methodInput = document.querySelector('input[name="_method"]');
                if (methodInput) {
                    methodInput.remove();
                }
            }
        }

        function editGallery(id) {
            // console.log('Editing gallery ID:', id); // Debug log

            // fetch(`{{ url('/gallery') }}/${id}`)
            fetch(`/gallery/${id}`)
                .then(response => {
                    console.log('Response status:', response.status); // Debug log
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Gallery data:', data); // Debug log

                    document.getElementById('modalTitle').textContent = 'Edit Gallery Item';
                    document.getElementById('galleryId').value = data.id;
                    document.getElementById('galleryTitle').value = data.title || '';
                    document.getElementById('galleryUrl').value = data.url;
                    document.getElementById('galleryIsActive').checked = data.isActive ?? true;

                    // Show existing image if available
                    if (data.image) {
                        document.getElementById('existingImage').src = data.image;
                        document.getElementById('existingImageContainer').classList.remove('hidden');
                    } else {
                        document.getElementById('existingImageContainer').classList.add('hidden');
                    }

                    // Clear preview and make image optional for update
                    clearImagePreview();
                    document.getElementById('imageRequiredLabel').classList.add('hidden');
                    document.getElementById('galleryImage').required = false;

                    // Set form untuk update - gunakan named route dengan parameter
                    document.getElementById('galleryForm').action = `{{ route('gallery.update', ':id') }}`.replace(':id', data.id);


                    let methodInput = document.querySelector('input[name="_method"]');
                    if (!methodInput) {
                        methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        document.getElementById('galleryForm').appendChild(methodInput);
                    }
                    methodInput.value = 'PUT';

                    openModal('edit', id);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load gallery data: ' + error.message);
                });
        }

        function deleteGallery(id) {
            console.log('Deleting gallery ID:', id); // Debug log

            if (confirm('Are you sure you want to delete this gallery item?')) {
                fetch(`{{ url('/gallery') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    console.log('Delete response status:', response.status); // Debug log
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Delete response:', data); // Debug log
                    if (data.success) {
                        showToast('Gallery item deleted successfully!', 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showToast(data.message || 'Failed to delete gallery item', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred while deleting the gallery item', 'error');
                });
            }
        }

        function closeModal() {
            document.getElementById('galleryModal').classList.add('hidden');
        }

        // Auto-hide notifications after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const notifications = document.querySelectorAll('#successNotification, #errorNotification');
            notifications.forEach(notification => {
                setTimeout(() => {
                    notification.classList.add('animate-slide-out');
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 5000);
            });
        });

        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');

            const toast = document.createElement('div');
            toast.className = `flex items-start max-w-md w-full bg-white rounded-lg shadow-lg border-l-4 p-4 animate-slide-in ${
                type === 'success' ? 'border-green-500' :
                type === 'error' ? 'border-red-500' :
                type === 'warning' ? 'border-yellow-500' :
                'border-blue-500'
            }`;

            const iconColor = type === 'success' ? 'text-green-500' :
                            type === 'error' ? 'text-red-500' :
                            type === 'warning' ? 'text-yellow-500' :
                            'text-blue-500';

            const iconPath = type === 'success' ?
                'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' :
                type === 'error' ?
                'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' :
                type === 'warning' ?
                'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' :
                'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';

            toast.innerHTML = `
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 ${iconColor}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${iconPath}"/>
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-900">${type.charAt(0).toUpperCase() + type.slice(1)}!</p>
                    <p class="mt-1 text-sm text-gray-600">${message}</p>
                </div>
                <button onclick="removeToast(this)" class="ml-4 flex-shrink-0">
                    <svg class="w-5 h-5 text-gray-400 hover:text-gray-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            `;

            container.appendChild(toast);

            // Auto remove after 5 seconds
            setTimeout(() => {
                removeToast(toast);
            }, 5000);
        }

        function removeToast(element) {
            const toast = element.tagName === 'BUTTON' ? element.parentElement : element;
            toast.classList.remove('animate-slide-in');
            toast.classList.add('animate-slide-out');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }

        // Close modal when clicking outside
        document.getElementById('galleryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Image preview functionality
        document.getElementById('galleryImage').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must not exceed 5MB!');
                    this.value = '';
                    clearImagePreview();
                    return;
                }

                // Validate file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Invalid file type! Please upload JPEG, PNG, GIF, or WebP image.');
                    this.value = '';
                    clearImagePreview();
                    return;
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imagePreview').src = e.target.result;
                    document.getElementById('imagePreviewContainer').classList.remove('hidden');
                    document.getElementById('existingImageContainer').classList.add('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                clearImagePreview();
            }
        });

        function clearImagePreview() {
            document.getElementById('galleryImage').value = '';
            document.getElementById('imagePreview').src = '';
            document.getElementById('imagePreviewContainer').classList.add('hidden');
        }


        function isValidUrl(string) {
            try {
                new URL(string);
                return true;
            } catch (_) {
                return false;
            }
        }
    </script>
</x-app-layout>
