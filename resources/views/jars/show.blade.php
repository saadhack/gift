@extends('layouts.app')

@section('title', $jar->title)

@section('content')
<div class="flex items-start justify-between mb-6 gap-4 flex-wrap">
    <div>
        <h1 class="text-2xl font-bold text-rose-600">{{ $jar->title }}</h1>
        <p class="text-sm text-gray-500">إلى: {{ $jar->receiver_name }}</p>
    </div>

    <form method="POST" action="{{ route('jars.destroy', $jar) }}"
          onsubmit="return confirm('هل أنت متأكد من حذف البرطمان؟ سيتم حذف كل الرسائل معه.')">
        @csrf
        @method('DELETE')
        <button class="text-sm text-red-500 hover:underline">حذف البرطمان</button>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-rose-100 p-5 mb-8">
    <h2 class="font-medium text-gray-700 mb-2">رابط المشاركة</h2>
    <div class="flex items-center gap-2">
        <input readonly value="{{ route('jar.public', $jar->share_token) }}"
               class="flex-1 rounded-lg border-gray-200 bg-gray-50 text-sm" id="shareLink">
        <button type="button"
                onclick="navigator.clipboard.writeText(document.getElementById('shareLink').value); this.innerText='تم النسخ ✓'"
                class="px-3 py-2 rounded-lg bg-rose-100 text-rose-600 text-sm hover:bg-rose-200 transition whitespace-nowrap">
            نسخ الرابط
        </button>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-rose-100 p-5 mb-8">
    <h2 class="font-medium text-gray-700 mb-3">إضافة رسالة جديدة</h2>
    <form method="POST" action="{{ route('messages.store', $jar) }}" class="space-y-3">
        @csrf
        <textarea name="content" rows="3" placeholder="اكتب ذكرى أو رسالة..."
                  class="w-full rounded-lg border-gray-300 focus:border-rose-400 focus:ring-rose-400">{{ old('content') }}</textarea>
        <button class="px-5 py-2 rounded-full bg-rose-500 text-white hover:bg-rose-600 transition">إضافة</button>
    </form>
</div>

<h2 class="font-medium text-gray-700 mb-3">الرسائل ({{ $jar->messages->count() }})</h2>

<div class="grid sm:grid-cols-2 gap-4">
    @forelse ($jar->messages as $message)
        <div class="rounded-xl p-4 border {{ $message->is_opened ? 'bg-gray-50 border-gray-200' : 'bg-rose-50 border-rose-200' }}">
            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $message->content }}</p>
            <div class="flex items-center justify-between mt-3">
                <span class="text-xs {{ $message->is_opened ? 'text-gray-400' : 'text-rose-500' }}">
                    {{ $message->is_opened ? 'تم فتحها' : 'لم تُفتح بعد' }}
                </span>
                <form method="POST" action="{{ route('messages.destroy', [$jar, $message]) }}"
                      onsubmit="return confirm('حذف هذه الرسالة؟')">
                    @csrf
                    @method('DELETE')
                    <button class="text-xs text-red-400 hover:underline">حذف</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-gray-400 text-sm">لا توجد رسائل بعد.</p>
    @endforelse
</div>
@endsection
