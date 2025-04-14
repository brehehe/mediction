document.addEventListener('DOMContentLoaded', function() {
    var sidebar = document.getElementById('sidebar');
    var mainContent = document.getElementById('main-content');
    var toggleButton = document.getElementById('toggleSidebar');

    // Cek localStorage dan atur tampilan awal
    if (localStorage.getItem('sidebarHidden') === 'true') {
        sidebar.classList.add('hidden');
        mainContent.classList.remove('md:ml-64');
    }

    toggleButton.addEventListener('click', function() {
        sidebar.classList.toggle('hidden');

        // Simpan status sidebar ke localStorage
        if (sidebar.classList.contains('hidden')) {
            mainContent.classList.remove('md:ml-64');
            localStorage.setItem('sidebarHidden', 'true');
        } else {
            mainContent.classList.add('md:ml-64');
            localStorage.setItem('sidebarHidden', 'false');
        }
    });
});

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
