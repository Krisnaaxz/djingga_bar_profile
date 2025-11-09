<x-app-layout>
    <x-slot name="title">Menu</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Menu Management') }}
            </h2>
            <button onclick="openModal('create')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add New Menu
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
                                <p class="text-3xl font-bold text-blue-600">{{ $menus->count() }}</p>
                            </div>
                            <div class="text-blue-500">
                                <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Search and Filter -->
                    <div class="mb-6 flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text" id="searchInput" placeholder="Search menu..."
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <select id="categoryFilter" class="py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">All Categories</option>
                                <option value="Coffee">Coffee</option>
                                <option value="Drink">Drink</option>
                                <option value="Local Food">Local Food</option>
                                <option value="Western Food">Western Food</option>
                                <option value="Steak">Steak</option>
                            </select>
                        </div>
                    </div>

                    <!-- Menu Table -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Testimonials List</h3>
                        </div>
                    @if ($menus->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="menuTableBody">
                                    @foreach($menus as $menu)
                                        <tr class="menu-row" data-category="{{ $menu->category }}" data-name="{{ strtolower($menu->name) }}" data-menu-id="{{ $menu->id }}">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                                                    class="w-16 h-16 object-cover rounded-lg">
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $menu->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    @if($menu->category == 'Coffee') bg-yellow-100 text-yellow-800
                                                    @elseif($menu->category == 'Drink') bg-blue-100 text-blue-800
                                                    @elseif($menu->category == 'Local Food') bg-green-100 text-green-800
                                                    @elseif($menu->category == 'Western Food') bg-purple-100 text-purple-800
                                                    @else bg-red-100 text-red-800 @endif">
                                                    {{ $menu->category }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                                                {{ $menu->description }}
                                            </td>
                                            <td class="pl-4 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex items-center space-x-4">
                                                    <!-- Edit & Delete Actions -->
                                                    <div class="flex items-center space-x-2">
                                                        <button onclick="editMenu({{ $menu->id }})"
                                                                class="text-indigo-600 hover:text-indigo-900 px-2 py-1 rounded transition-colors">
                                                            Edit
                                                        </button>
                                                        <span class="text-gray-300">|</span>
                                                        <button onclick="deleteMenu({{ $menu->id }})"
                                                                class="text-red-600 hover:text-red-900 px-2 py-1 rounded transition-colors">
                                                            Delete
                                                        </button>
                                                    </div>

                                                    <!-- Signature Checkbox Section -->
                                                    <div class="flex items-center bg-gray-50 px-3 py-2 rounded-lg border">
                                                        <input type="checkbox"
                                                            id="signature_{{ $menu->id }}"
                                                            class="signature-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                                            {{ $menu->isSignature ? 'checked' : '' }}
                                                            onchange="toggleSignature({{ $menu->id }}, this.checked)">
                                                        <label for="signature_{{ $menu->id }}" class="ml-2 text-sm text-gray-700 cursor-pointer font-medium  {{ $menu->isSignature ? 'text-green-600' : 'text-gray-700' }}">
                                                            Signature ⭐
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="px-6 py-12 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No menu items found</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by adding your first menu.</p>
                            <div class="mt-6">
                                <button onclick="openModal('create')" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    Add Menu
                                </button>
                            </div>
                        </div>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <!-- Modal for Create/Edit -->
    <div id="menuModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-lg max-w-md w-full">
                <div class="px-6 py-4 border-b">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900">Add New Menu</h3>
                </div>
                <form id="menuForm" method="POST" action="{{route('menu.store')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="px-6 py-4 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Menu Name <span class="text-red-600">*</span>
                            </label>
                            <input type="text" id="menuName" name="name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <input type="hidden" id="menuId" name="id">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Category <span class="text-red-600">*</span>
                            </label>
                            <select id="menuCategory" name="category" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select Category</option>
                                <option value="Coffee">Coffee</option>
                                <option value="Drink">Drink</option>
                                <option value="Local Food">Local Food</option>
                                <option value="Western Food">Western Food</option>
                                <option value="Steak">Steak</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Price <span class="text-red-600">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 font-medium">
                                    Rp
                                </span>
                                <input type="number" id="menuPrice" name="price" required min="0"
                                       class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="0">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Enter price in Rupiah (e.g., 25000 for Rp 25.000)</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description
                                <span class="text-red-600">*</span>
                            </label>
                            <textarea id="menuDescription" name="description" rows="3" required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Image
                                <span id="imageRequiredLabel" class="text-red-600">*</span>
                            </label>
                            <input type="file" id="menuImage" name="image" accept="image/*"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <div id="currentImage" class="mt-2 hidden">
                                <img src="" alt="Current image" class="w-20 h-20 object-cover rounded">
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()"
                                class="px-4 py-2 text-gray-700 bg-gray-200 rounded hover:bg-gray-300">Cancel</button>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            filterTable();
        });

        document.getElementById('categoryFilter').addEventListener('change', function() {
            filterTable();
        });

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const categoryFilter = document.getElementById('categoryFilter').value;
            const rows = document.querySelectorAll('.menu-row');

            rows.forEach(row => {
                const name = row.getAttribute('data-name');
                const category = row.getAttribute('data-category');

                const matchesSearch = name.includes(searchTerm);
                const matchesCategory = !categoryFilter || category === categoryFilter;

                if (matchesSearch && matchesCategory) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Modal functions
        function openModal(mode, menuId = null) {
            document.getElementById('menuModal').classList.remove('hidden');

            if (mode === 'create') {
                document.getElementById('modalTitle').textContent = 'Add New Menu';
                document.getElementById('menuForm').reset();
                document.getElementById('menuId').value = null;
                document.getElementById('currentImage').classList.add('hidden');

                // Gambar wajib saat create
                document.getElementById('menuImage').required = true;
                document.getElementById('imageRequiredLabel').classList.remove('hidden');
            } else if (mode === 'edit') {
                // Gambar tidak wajib saat edit (sudah ada gambar lama)
                document.getElementById('menuImage').required = false;
                document.getElementById('imageRequiredLabel').classList.add('hidden');
            }
        }

        function closeModal() {
            document.getElementById('menuModal').classList.add('hidden');
        }

        function editMenu(id) {
            // Fetch menu data and populate form
            fetch(`/menu/${id}`)
                .then(response => response.json())
                .then(data => {
                    console.log(data);  //debugging purpose
                    document.getElementById('modalTitle').textContent = 'Edit Menu';
                    document.getElementById('menuId').value = data.id;
                    document.getElementById('menuName').value = data.name;
                    document.getElementById('menuCategory').value = data.category;
                    // Format price tanpa pemisah ribuan untuk input type number
                    document.getElementById('menuPrice').value = Math.round(data.price);
                    document.getElementById('menuDescription').value = data.description;

                    if (data.image) {
                        document.getElementById('currentImage').classList.remove('hidden');
                        document.getElementById('currentImage').querySelector('img').src = `/storage/${data.image}`;
                    }

                    // Set form untuk update - gunakan named route dengan parameter
                    document.getElementById('menuForm').action = `{{ route('menu.update', ':id') }}`.replace(':id', data.id);

                    // Add method spoofing untuk PUT
                    let methodInput = document.querySelector('input[name="_method"]');
                    if (!methodInput) {
                        methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        document.getElementById('menuForm').appendChild(methodInput);
                    }
                    methodInput.value = 'PUT';

                    openModal('edit', id);
                });
        }

        function deleteMenu(id) {
            if (confirm('Are you sure you want to delete this menu item?')) {
                fetch(`/hapus-menu/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Menu item deleted successfully!', 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showToast(data.message || 'Failed to delete menu item', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred while deleting the menu item', 'error');
                });
            }
        }

        function toggleSignature(menuId, isSignature) {
            const row = document.querySelector(`tr[data-menu-id="${menuId}"]`);

            fetch(`/signature-menu/${menuId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    isSignature: isSignature
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log(data); //debugging purpose
                if (data.success) {

                    // Update checkbox visual state
                    const checkbox = document.getElementById(`signature_${menuId}`);
                    checkbox.checked = isSignature;

                    // Update label color
                    const label = checkbox.nextElementSibling;
                    if (isSignature) {
                        label.classList.remove('text-gray-700');
                        label.classList.add('text-green-600', 'font-semibold');
                    } else {
                        label.classList.remove('text-green-600', 'font-semibold');
                        label.classList.add('text-gray-700');
                    }

                    // Optional: Show toast notification
                    showToast(`Menu ${isSignature ? 'marked as signature' : 'unmarked as signature'}`, 'success');
                } else {
                    // Revert checkbox state if failed
                    document.getElementById(`signature_${menuId}`).checked = !isSignature;
                    showToast(data.message || 'Failed to update signature status', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById(`signature_${menuId}`).checked = !isSignature;
                showToast('An error occurred while updating signature status', 'error');
            });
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
        document.getElementById('menuModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</x-app-layout>
