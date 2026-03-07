<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Unauthorized</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
<div class="max-w-md w-full mx-4">
    <!-- Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-full mb-4">
                <i class="fas fa-lock text-4xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-white">403</h1>
            <p class="text-red-100 mt-1">Access Denied</p>
        </div>

        <!-- Body -->
        <div class="p-6 text-center">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">
                Unauthorized Access
            </h2>
            <p class="text-gray-600 mb-6">
                You don't have permission to access this page. Please contact your administrator if you believe this is a mistake.
            </p>

            <!-- Required Permission Info -->
            @if(isset($requiredPermission))
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 text-left">
                    <p class="text-sm text-yellow-700">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Required:</strong> {{ $requiredPermission }}
                    </p>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ url()->previous() }}" class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Go Back
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-6 py-4 text-center border-t border-gray-100">
            <p class="text-xs text-gray-500">
                Logged in as: <span class="font-medium text-gray-700">{{ auth()->user()->name ?? 'Guest' }}</span>
            </p>
            @if(auth()->check() && auth()->user()->roles->isNotEmpty())
                <p class="text-xs text-gray-400 mt-1">
                    Role: {{ auth()->user()->roles->pluck('name')->join(', ') }}
                </p>
            @endif
        </div>
    </div>

    <!-- Help Links -->
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-500">
            Need help?
            <a href="mailto:admin@example.com" class="text-indigo-600 hover:text-indigo-800 font-medium">Contact Administrator</a>
        </p>
    </div>
</div>
</body>
</html>
