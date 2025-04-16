document.addEventListener('DOMContentLoaded', function() {
    var sidebar = document.getElementById('sidebar');
    var mainContent = document.getElementById('main-content');
    var toggleButton = document.getElementById('toggleSidebar');

    var isMobile = window.innerWidth < 768;

    // Jika mobile, sembunyikan sidebar tanpa mengubah localStorage
    if (isMobile) {
        sidebar.classList.add('hidden');
        mainContent.classList.remove('md:ml-64');
    } else {
        // Cek localStorage dan atur tampilan awal
        if (localStorage.getItem('sidebarHidden') === 'true') {
            sidebar.classList.add('hidden');
            mainContent.classList.remove('md:ml-64');
        }
    }

    toggleButton.addEventListener('click', function() {
        sidebar.classList.toggle('hidden');

        // Simpan status sidebar ke localStorage (hanya untuk desktop)
        if (!isMobile) {
            if (sidebar.classList.contains('hidden')) {
                mainContent.classList.remove('md:ml-64');
                localStorage.setItem('sidebarHidden', 'true');
            } else {
                mainContent.classList.add('md:ml-64');
                localStorage.setItem('sidebarHidden', 'false');
            }
        }
    });
});


// Fungsi toggleSubmenu dibuat global
window.toggleSubmenu = function(id) {
    const submenu = document.getElementById(id);
    const arrow = document.getElementById(id + '-arrow');

    if (submenu) {
        submenu.classList.toggle('open');
    }

    if (arrow) {
        arrow.classList.toggle('rotate');
    }
}
