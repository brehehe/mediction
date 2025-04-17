<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Mediction</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-white">
    @include('layout.navbar')
    @include('layout.sidebar')

    <main id="main-content" class="ml-64 h-screen flex flex-col">
        <!-- Wrapper konten utama dan footer -->
        <div class="flex flex-col flex-grow mt-16 ">

            <!-- Konten Utama -->
            <div class="h-full flex-grow p-5">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="p-4 bg-white border-t text-sm text-gray-500 text-center" style="margin-top: 14px">
                © 2025 Your Mediction. All rights reserved.
            </footer>

        </div>
    </main>



    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
