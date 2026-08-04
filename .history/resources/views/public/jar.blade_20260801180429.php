<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $jar->title }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-b from-rose-100 via-purple-50 to-indigo-100 min-h-screen flex items-center justify-center px-4 py-10">

    <div class="max-w-md w-full text-center">
        <div class="text-6xl mb-4">🫙</div>
        <h1 class="text-2xl font-bold text-rose-600 mb-1">{{ $jar->title }}</h1>
        <p class="text-gray-500 mb-8">من {{ $jar->user->name }} إلى {{ $jar->receiver_name }}</p>

        @if (session('empty'))
            <div class="bg-white rounded-2xl shadow-sm border border-rose-100 p-8 mb-6">
                <p class="text-gray-500">لقد تم فتح كل الرسائل في هذا البرطمان 💝</p>
            </div>
        @elseif (session('message'))
            <div class="bg-white rounded-2xl shadow-md border border-rose-200 p-8 mb-6">
                <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ session('message')->content }}</p>
            </div>
        @endif

        @if ($remaining > 0)
            <form method="POST" action="{{ route('jar.draw', $jar->share_token) }}">
                @csrf
                <button class="px-8 py-3 rounded-full bg-rose-500 text-white font-medium hover:bg-rose-600 transition shadow-sm">
                    اسحب رسالة 💌
                </button>
            </form>
            <p class="text-xs text-gray-400 mt-4">{{ $remaining }} رسالة متبقية</p>
        @else
            <p class="text-gray-400 text-sm">لا توجد رسائل غير مفتوحة حاليًا.</p>
        @endif
    </div>

</body>
</html>
