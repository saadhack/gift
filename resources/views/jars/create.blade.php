@extends('layouts.app')

@section('title', 'إنشاء برطمان جديد')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-2xl shadow-sm border border-rose-100 p-6">
    <h1 class="text-xl font-bold text-rose-600 mb-6">إنشاء برطمان جديد 🫙</h1>

    <form method="POST" action="{{ route('jars.store') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">اسم البرطمان</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full rounded-lg border-gray-300 focus:border-rose-400 focus:ring-rose-400"
                   placeholder="مثال: لحظاتنا الجميلة">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">اسم الشخص المستلم</label>
            <input type="text" name="receiver_name" value="{{ old('receiver_name') }}"
                   class="w-full rounded-lg border-gray-300 focus:border-rose-400 focus:ring-rose-400"
                   placeholder="مثال: سارة">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">الثيم (اختياري)</label>
            <select name="theme" class="w-full rounded-lg border-gray-300 focus:border-rose-400 focus:ring-rose-400">
                <option value="default">وردي هادئ</option>
                <option value="purple">بنفسجي</option>
                <option value="blue">أزرق سماوي</option>
            </select>
        </div>

        <button class="w-full py-2.5 rounded-full bg-rose-500 text-white font-medium hover:bg-rose-600 transition">
            إنشاء البرطمان
        </button>
    </form>
</div>
@endsection
