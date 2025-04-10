<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mediction - Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    @stack('styles')
    @stack('scripts')
</head>

<body class="min-h-screen">
    @yield('content')

    @stack('scripts')
    @livewireScripts

    <script>
        // Make sure Alpine.js is loaded via app.js
        document.addEventListener('alpine:init', () => {
            // Additional Alpine.js components can be initialized here if needed
        });

        // For prototype: Login button redirect to dashboard
        document.addEventListener('DOMContentLoaded', function() {
            const loginButton = document.getElementById('loginButton');

            loginButton.addEventListener('click', function(e) {
                e.preventDefault();

                // For prototype, just redirect to dashboard route
                // In a real app, you would validate and submit the form
                window.location.href = "{{ route('admin.dashboard') }}";

                // If you prefer using controller, uncomment this:
                // window.location.href = "/admin/dashboard";
            });
        });
    </script>
</body>

</html>
