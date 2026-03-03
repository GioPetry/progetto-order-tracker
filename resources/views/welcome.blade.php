<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white shadow-lg rounded-lg p-8 text-center">
        <h1 class="text-3xl font-bold text-indigo-600 mb-4">Order Tracker</h1>
        <p class="text-gray-600 mb-8">Benvenuto nel sistema di gestione ordini e clienti.</p>
        
        @if (Route::has('login'))
            <div class="space-y-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full py-2 bg-indigo-600 text-white rounded-md font-semibold hover:bg-indigo-700">Vai alla Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full py-2 bg-indigo-600 text-white rounded-md font-semibold hover:bg-indigo-700">Accedi</a>
                @endauth
            </div>
        @endif
    </div>
</body>
</html>