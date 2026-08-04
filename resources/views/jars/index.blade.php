@extends('layouts.app')

@section('title', 'برطماناتي')

@section('content')
<h1 class="text-2xl font-bold text-rose-600 mb-6">برطماناتي 🫙</h1>

@if ($jars->isEmpty())
    <div class="text-center py-20 bg-white/60 rounded-2xl border border-rose-100">
        <div class="text-5xl mb-4">🫙</div>
        <p class="text-gray-400 text-lg mb-4">لا يوجد لديك أي برطمان بعد</p>
        <a href="{{ route('jars.create') }}"
           class="inline-block px-5 py-2.5 rounded-full bg-rose-500 text-white hover:bg-rose-600 transition">
            أنشئ أول برطمان
        </a>
    </div>
@else
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($jars as $jar)
            <a href="{{ route('jars.show', $jar) }}"
               class="block bg-white rounded-2xl shadow-sm hover:shadow-md transition p-5 border border-rose-100">
                <div class="text-4xl mb-3">🫙</div>
                <h2 class="font-bold text-lg text-gray-800 truncate">{{ $jar->title }}</h2>
                <p class="text-sm text-gray-500 mt-1">إلى: {{ $jar->receiver_name }}</p>
                <p class="text-xs text-gray-400 mt-3">{{ $jar->messages_count }} رسالة</p>
            </a>
        @endforeach
    </div>
@endif
@endsection
