<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AMS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
        <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" x-data="{ sidebarOpen: false }" @keydown.window.escape="sidebarOpen = false">
        <div class="min-h-screen bg-gray-100">

        <!-- Sidebar Component -->
        @include('layouts.sidebar')

        <!-- Page Content Wrapper -->
        <div class="lg:pl-64 flex flex-col min-h-screen transition-all duration-300">
            @include('layouts.navigation')

            <!-- Main Content Area -->
            <main class="flex-1 py-6 px-4 sm:px-6 lg:px-8">
                <div class="container mx-auto">
                    {{ $slot ?? '' }}
                </div>
            </main>

            <!-- Footer (Optional) -->
            <footer class="bg-white border-t border-gray-200 mt-auto">
                <div class="container mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    <p class="text-center text-sm text-gray-500">
                        &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                    </p>
                </div>
            </footer>
        </div>
    </div>
    <x-toastr/>
    </body>
</html>
