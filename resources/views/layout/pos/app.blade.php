<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>Mediction</title>
    <!-- Tailwind CSS & Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css">
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=inter:400,600,700" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
        }

        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #1e3a8a66;
            border-radius: 3px;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Back to Top Button Animation */
        #backToTop {
            transition: all 0.3s ease;
        }

        #backToTop:hover {
            transform: translateY(-3px);
        }
    </style>
    @livewireStyles
</head>

<body class="bg-blue-50 min-h-screen text-[#1E3A8A]">
    @include('layout.pos.header')
    @yield('content')
    @include('layout.pos.footer')
    <script>
        // Update DateTime
        function updateDateTime() {
            const now = new Date();

            // Array nama bulan dalam bahasa Indonesia
            const bulan = [
                "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                "Juli", "Agustus", "September", "Oktober", "November", "Desember"
            ];

            // Array nama hari dalam bahasa Indonesia
            const hari = [
                "Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"
            ];

            // Format tanggal Indonesia
            const formatted = hari[now.getDay()] + ', ' +
                now.getDate() + ' ' +
                bulan[now.getMonth()] + ' ' +
                now.getFullYear() + ' ' +
                String(now.getHours()).padStart(2, '0') + ':' +
                String(now.getMinutes()).padStart(2, '0') + ':' +
                String(now.getSeconds()).padStart(2, '0') + ' WIB';

            document.querySelector('#currentDateTime span').textContent = formatted;
        }

        // Update setiap detik
        setInterval(updateDateTime, 1000);


        // Back to Top functionality
        const backToTopButton = document.getElementById('backToTop');

        window.onscroll = function() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                backToTopButton.classList.remove('hidden');
            } else {
                backToTopButton.classList.add('hidden');
            }
        };

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Prevent form resubmission on refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        // On page load/refresh, scroll to top
        window.onload = function() {
            window.scrollTo(0, 0);
        }
    </script>
    @livewireScripts
</body>

</html>
