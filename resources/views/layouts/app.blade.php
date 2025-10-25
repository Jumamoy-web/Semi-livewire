<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livewire CRUD</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-gray-100">
    <!-- 🔹 Stylish Centered Navigation Bar -->
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-lg">
        <div class="container mx-auto px-6 py-5 flex flex-col items-center">
            <!-- Logo -->
            <a href="/" class="text-3xl font-extrabold text-white tracking-wide hover:text-yellow-300 transition duration-300 mb-4">
                Livewire CRUD
            </a>

            <!-- Navigation Buttons -->
            <div class="flex space-x-8">
                <a href="/"
                   class="bg-white text-blue-700 px-8 py-3 text-lg rounded-lg font-semibold shadow-md hover:scale-105 hover:bg-blue-100 transition-all duration-300">
                    List
                </a>
                <a href="/create"
                   class="bg-yellow-400 text-gray-900 px-8 py-3 text-lg rounded-lg font-semibold shadow-md hover:scale-105 hover:bg-yellow-300 transition-all duration-300">
                    Form
                </a>
            </div>
        </div>
    </nav>

    <!-- 🔹 Main Content -->
    <div class="container mx-auto p-6">
        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>
