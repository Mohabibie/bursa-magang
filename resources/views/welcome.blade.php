<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bursa Magang Mahasiswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-sky-50 text-gray-800">
    <nav class="flex items-center justify-between px-6 py-4 mx-auto max-w-6xl">
        <span class="text-lg font-bold text-indigo-600">Bursa<span class="text-gray-800">Magang</span></span>
        <div class="flex gap-3 text-sm font-medium">
            @auth
                <a href="{{ route('dashboard') }}" class="px-4 py-2 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 text-indigo-600">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Daftar</a>
            @endauth
        </div>
    </nav>

    <main class="px-6 py-20 mx-auto text-center max-w-3xl">
        <h1 class="text-4xl font-extrabold leading-tight md:text-5xl">
            Temukan <span class="text-indigo-600">magang</span> dan kerja part-time untuk mahasiswa
        </h1>
        <p class="mt-4 text-lg text-gray-600">
            Perusahaan memasang lowongan, mahasiswa melamar dengan CV, dan status seleksi bisa dipantau langsung.
        </p>
        <div class="flex justify-center gap-3 mt-8">
            <a href="{{ route('register') }}" class="px-6 py-3 font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Mulai Sekarang</a>
            <a href="{{ route('login') }}" class="px-6 py-3 font-medium bg-white rounded-lg ring-1 ring-gray-200 hover:bg-gray-50">Masuk</a>
        </div>

        <div class="grid gap-4 mt-16 text-left md:grid-cols-3">
            <div class="p-5 bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
                <p class="font-semibold">Untuk Pelamar</p>
                <p class="mt-1 text-sm text-gray-600">Cari, filter, dan lamar lowongan dengan unggah CV.</p>
            </div>
            <div class="p-5 bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
                <p class="font-semibold">Untuk Perusahaan</p>
                <p class="mt-1 text-sm text-gray-600">Kelola lowongan dan seleksi pelamar dengan mudah.</p>
            </div>
            <div class="p-5 bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
                <p class="font-semibold">Untuk Admin</p>
                <p class="mt-1 text-sm text-gray-600">Pantau seluruh pengguna, lowongan, dan lamaran.</p>
            </div>
        </div>
    </main>
</body>
</html>