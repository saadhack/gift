<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory Jar - برطمان الذكريات</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-b from-rose-100 via-purple-50 to-indigo-100 min-h-screen flex items-center justify-center px-4">

    <div class="max-w-lg w-full text-center">
        <div class="text-7xl mb-6">🫙</div>
        <h1 class="text-3xl font-bold text-rose-600 mb-3">Memory Jar</h1>
        <p class="text-gray-500 mb-10">اجمع ذكرياتك ورسائلك الجميلة في برطمان رقمي، وشاركه مع من تحب.</p>

        <div class="flex items-center justify-center gap-4">
            <a href="{{ route('login') }}"
               class="px-6 py-2.5 rounded-full bg-rose-500 text-white font-medium hover:bg-rose-600 transition">
                تسجيل الدخول
            </a>
            <a href="{{ route('register') }}"
               class="px-6 py-2.5 rounded-full bg-white text-rose-600 font-medium border border-rose-200 hover:bg-rose-50 transition">
                إنشاء حساب
            </a>
        </div>
    </div>

</body>
</html>
