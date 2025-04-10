<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengiriman ke Resto - Pondok Pindang Umak</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .delivery-row {
            transition: all 0.2s ease;
        }
        .delivery-row:hover {
            background-color: rgba(249, 115, 22, 0.05);
        }
        .modal {
            transition: opacity 0.2s ease;
        }
        .modal-content {
            transition: transform 0.3s ease;
        }
    </style>



<style>
    /* Custom scrollbar styles */
    .overflow-y-auto::-webkit-scrollbar {
        width: 5px;
    }

    .overflow-y-auto::-webkit-scrollbar-track {
        background: transparent;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb {
        background-color: rgba(30, 58, 138, 0.3);
        border-radius: 20px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background-color: rgba(30, 58, 138, 0.5);
    }

    /* Animation for submenu */
    .submenu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }

    .submenu.open {
        max-height: 500px;
    }

    /* Submenu indicator rotation */
    .menu-arrow {
        transition: transform 0.3s ease;
    }

    .menu-arrow.rotate {
        transform: rotate(90deg);
    }
    #sidebar {
    transition: transform 0.3s ease;
    transform: translateX(0); /* Visible position */
}

#sidebar.hidden {
    transform: translateX(-100%); /* Hidden position */
}

</style>


</head>
<body class="bg-orange-50">
    @include('layout.navbar')
    @include('layout.sidebar')

    <main id="main-content" class="md:ml-64 pt-16">
        @yield('content')
    </main>

    <!-- Add Delivery Modal -->
    <div id="deliveryModal" class="modal hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div class="modal-content bg-white rounded-xl shadow-xl transform transition-all sm:max-w-lg sm:w-full">
                <div class="absolute top-0 right-0 pt-4 pr-4">
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Pengiriman Baru</h3>

                    <form id="deliveryForm" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Resto Tujuan</label>
                            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="">Pilih Resto</option>
                                <option value="1">Resto Pindang 1</option>
                                <option value="2">Resto Pindang 2</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal Pengiriman</label>
                            <input type="datetime-local" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>

                        <div id="productList">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Produk</label>
                            <div class="space-y-2">
                                <div class="product-item flex items-center gap-2">
                                    <select class="flex-1 px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                        <option value="">Pilih Produk</option>
                                        <option value="tongkol">Pindang Tongkol</option>
                                        <option value="kembung">Pindang Kembung</option>
                                    </select>
                                    <input type="number" placeholder="Qty" min="1"
                                        class="w-24 px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                    <button type="button" onclick="removeProduct(this)" class="text-red-500 hover:text-red-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <button type="button" onclick="addProduct()" class="mt-2 text-orange-600 hover:text-orange-800 text-sm">
                                + Tambah Produk Lain
                            </button>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                            <textarea rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"></textarea>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4">
                            <button type="button" onclick="closeModal()"
                                class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 bg-orange-600 text-white rounded-lg text-sm font-medium hover:bg-orange-700">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal() {
            const modal = document.getElementById('deliveryModal');
            modal.classList.remove('hidden');
        }

        function closeModal() {
            const modal = document.getElementById('deliveryModal');
            modal.classList.add('hidden');
        }

        function addProduct() {
            const productList = document.getElementById('productList');
            const productItem = document.querySelector('.product-item').cloneNode(true);
            productItem.querySelector('select').value = '';
            productItem.querySelector('input').value = '';
            productList.querySelector('.space-y-2').appendChild(productItem);
        }

        function removeProduct(button) {
            const productItems = document.querySelectorAll('.product-item');
            if (productItems.length > 1) {
                button.closest('.product-item').remove();
            }
        }

        // Close modal when clicking outside
        document.getElementById('deliveryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Form submission
        document.getElementById('deliveryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // Add your form submission logic here
            closeModal();
        });
    </script>

    <script>
        function toggleSubmenu(id) {
            const submenu = document.getElementById(id);
            const arrow = document.getElementById(id + '-arrow');

            if (submenu) {
                submenu.classList.toggle('open');
            }

            if (arrow) {
                arrow.classList.toggle('rotate');
            }
        }
    </script>

    <script>
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            var sidebar = document.getElementById('sidebar');
            var mainContent = document.getElementById('main-content');

            // Toggle sidebar visibility
            sidebar.classList.toggle('hidden');

            // Adjust margin-left of main content when sidebar is hidden or shown
            if (sidebar.classList.contains('hidden')) {
                mainContent.classList.remove('md:ml-64');
            } else {
                mainContent.classList.add('md:ml-64');
            }
        });

    </script>

</body>
</html>
