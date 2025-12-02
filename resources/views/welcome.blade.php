<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShareSpace - Connect & Share</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Figtree', sans-serif; }
    </style>
</head>
<body class="h-full bg-gradient-to-br from-purple-600 via-pink-600 to-blue-600">

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="text-center text-white">
            <h1 class="text-7xl md:text-8xl font-black mb-6 drop-shadow-2xl">
                ShareSpace
            </h1>
            <p class="text-2xl md:text-3xl font-light mb-12 opacity-90">
                Where moments become memories
            </p>

            <div class="space-x-6">
                <a href="{{ route('login') }}" 
                   class="inline-block bg-white text-purple-600 px-10 py-5 rounded-2xl text-xl font-bold hover:bg-gray-100 transition shadow-2xl">
                    Log In
                </a>
                <a href="{{ route('register') }}" 
                   class="inline-block bg-transparent border-4 border-white px-10 py-5 rounded-2xl text-xl font-bold hover:bg-white hover:text-purple-600 transition shadow-2xl">
                    Join Now
                </a>
            </div>

            <p class="mt-16 text-lg opacity-80">
                Powered by Laravel 12 • Built by Asjad Ahmed Afrahim
            </p>
        </div>
    </div>

</body>
</html>