<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">🎮 Game Store</h1>
                <p class="text-gray-600 mt-2">Tempat download game terbaik</p>
            </div>
            
            <div class="space-y-4">
                <a href="{{ route('login') }}" 
                   class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-200 block text-center font-medium">
                    Login
                </a>
                
                <a href="{{ route('register') }}" 
                   class="w-full bg-gray-200 text-gray-800 py-3 px-4 rounded-lg hover:bg-gray-300 transition duration-200 block text-center font-medium">
                    Register
                </a>
            </div>

            <div class="mt-8 text-center text-sm text-gray-500">
                <p>Admin: admin@gmail.com / 12345678</p>
            </div>
        </div>
    </div>
</body>
</html>