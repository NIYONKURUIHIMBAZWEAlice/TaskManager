<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-lg rounded-2xl p-10 max-w-md w-full text-center">

        <!-- Logo / Title -->
        <div class="mb-6">
            <h1 class="text-4xl font-bold text-blue-600">Task Manager</h1>
            <p class="text-gray-500 mt-2">Organize your tasks, boost your productivity.</p>
        </div>

        <!-- Buttons -->
        <div class="flex flex-col gap-4 mt-8">
            <a href="/register"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg text-lg font-semibold hover:bg-blue-700 transition">
                Get Started — Register
            </a>
            <a href="/login"
                class="border border-blue-600 text-blue-600 px-6 py-3 rounded-lg text-lg font-semibold hover:bg-blue-50 transition">
                Already have an account? Login
            </a>
        </div>

    </div>

</body>
</html>