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

<body class="bg-orange-50">
    @include('layout.navbar')
    @include('layout.sidebar')

    <main id="main-content" class="fixed top-0 left-0 w-full pt-16 transition-all duration-300 ml-64">
        <div class="main-content transition-all duration-300  mr-64">
            <div class="min-h-screen p-5 bg-gradient-to-br from-[#F8FAFC] to-[#C3D4EC]/20">
                @yield('content')
            </div>
        </div>
    </main>
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
