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
        {{-- FIX: emoji is purely decorative, hide it from screen readers so they
             don't announce "jar emoji" before the actual page title --}}
        <div class="text-6xl mb-4" aria-hidden="true">🫙</div>

        <h1 class="text-2xl font-bold text-rose-600 mb-1">{{ $jar->title }}</h1>

        {{-- FIX: matched to the real relations ($jar->user->name / $jar->receiver_name)
             and guarded against a missing/deleted user so the page doesn't 500 --}}
        <p class="text-gray-500 mb-8">من {{ $jar->user->name ?? 'مجهول' }} إلى {{ $jar->receiver_name }}</p>

        {{-- FIX: aria-live so screen reader users are told when a message appears
             after submitting the form, without needing to re-scan the page --}}
        <div aria-live="polite">
            @if (session('empty'))
                <div class="bg-white rounded-2xl shadow-sm border border-rose-100 p-8 mb-6 motion-safe:animate-[fadeIn_0.4s_ease-out]">
                    <p class="text-gray-500">لقد تم فتح كل الرسائل في هذا البرطمان 💝</p>
                </div>
            @elseif (session('message'))
                <div class="bg-white rounded-2xl shadow-md border border-rose-200 p-8 mb-6 motion-safe:animate-[fadeIn_0.4s_ease-out]">
                    {{-- FIX: null-safe access in case the message was saved without content --}}
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ session('message')->content ?? '' }}</p>
                </div>
            @endif
        </div>

        @if ($remaining > 0)
            <form method="POST" action="{{ route('jar.draw', $jar->share_token) }}" id="drawForm">
                @csrf
                <button
                    type="submit"
                    id="drawBtn"
                    class="px-8 py-3 rounded-full bg-rose-500 text-white font-medium hover:bg-rose-600 transition motion-reduce:transition-none shadow-sm disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    <span id="drawBtnLabel">اسحب رسالة 💌</span>
                </button>
            </form>
            {{-- FIX: guarded plural/singular-agnostic count text stays as-is per your copy,
                 just kept consistent with $remaining being an int --}}
            <p class="text-xs text-gray-400 mt-4">{{ $remaining }} رسالة متبقية</p>
        @else
            <p class="text-gray-400 text-sm">لا توجد رسائل غير مفتوحة حاليًا.</p>
        @endif
    </div>

    {{--
        FIX: prevents the classic "double submit" bug — if the user double-taps the
        button (very common on mobile) or the network is slow, this stops a second
        POST from firing while the first one is still in flight. Plain vanilla JS,
        no dependency on Alpine/other JS libs that may or may not be in app.js.
    --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('drawForm');
            const btn = document.getElementById('drawBtn');
            const label = document.getElementById('drawBtnLabel');
            if (!form || !btn) return;

            form.addEventListener('submit', () => {
                if (btn.disabled) return;
                btn.disabled = true;
                if (label) label.textContent = 'جارِ السحب...';
            });
        });
    </script>

    {{-- FIX: minimal keyframes for the message reveal; scoped locally so it doesn't
         require touching your Tailwind config / app.css build --}}
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

</body>
</html>