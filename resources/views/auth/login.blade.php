<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - Memory Jar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-b from-rose-50 via-purple-50 to-indigo-50 min-h-screen flex items-center justify-center px-4">

    <div class="max-w-sm w-full bg-white rounded-2xl shadow-sm border border-rose-100 p-6">
        <div class="text-center mb-6">
            <div class="text-4xl mb-2">🫙</div>
            <h1 class="text-xl font-bold text-rose-600">تسجيل الدخول</h1>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-100 text-red-700 px-4 py-3 text-sm">
                <ul class="list-disc pr-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full rounded-lg border-gray-300 focus:border-rose-400 focus:ring-rose-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">كلمة المرور</label>
                <input type="password" name="password"
                       class="w-full rounded-lg border-gray-300 focus:border-rose-400 focus:ring-rose-400">
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-rose-500">
                تذكرني
            </label>

            <button class="w-full py-2.5 rounded-full bg-rose-500 text-white font-medium hover:bg-rose-600 transition">
                دخول
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            ليس لديك حساب؟
            <a href="{{ route('register') }}" class="text-rose-600 hover:underline">أنشئ حساب جديد</a>
        </p>
    </div>

</body>
</html>
