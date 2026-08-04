<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Memory Jar')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-b from-rose-50 via-purple-50 to-indigo-50 min-h-screen text-gray-800 antialiased">

    @auth
    <nav class="bg-white/70 backdrop-blur border-b border-rose-100 shadow-sm sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between flex-wrap gap-3">
            <a href="{{ route('jars.index') }}" class="text-xl font-bold text-rose-600">🫙 Memory Jar</a>

            <div class="flex items-center gap-3 text-sm">
                <span class="text-gray-500 hidden sm:inline">مرحباً، {{ auth()->user()->name }}</span>

                <a href="{{ route('jars.create') }}"
                   class="px-3 py-1.5 rounded-full bg-rose-500 text-white hover:bg-rose-600 transition">
                    + برطمان جديد
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-gray-500 hover:text-rose-600 transition">خروج</button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <main class="max-w-5xl mx-auto px-4 py-8">

        @if (session('success'))
            <div class="mb-6 rounded-xl bg-emerald-100 text-emerald-700 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-100 text-red-700 px-4 py-3 text-sm">
                <ul class="list-disc pr-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
