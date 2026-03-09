<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD LARAVEL</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="h-full bg-gray-100 text-gray-900 flex items-center justify-center">

    <div class="w-full max-w-3xl px-auto">
        <div class="bg-white py-52 px-24 rounded-2xl border-blue-500 hover:border-blue-300 hover:b-2 text-center">
            <h1 class="text-5xl font-extrabold text-gray-900 mb-6">
                Gestor d'<span class="text-blue-600">Alumnes</span>
            </h1>

            <div class="flex justify-center gap-4 mt-8">
                <a href="{{ route('alumne.index') }}"
                    class="bg-gray-900 text-white px-8 py-3 rounded-xl font-semibold hover:bg-gray-800">
                    Accedir
                </a>
            </div>
        </div>
    </div>

</body>

</html>
