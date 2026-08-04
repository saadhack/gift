<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJarRequest;
use App\Models\Jar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class JarController extends Controller
{
    /**
     * عرض كل البرطمانات الخاصة بالمستخدم الحالي.
     */
    public function index()
    {
        $jars = Auth::user()
            ->jars()
            ->withCount('messages')
            ->latest()
            ->get();

        return view('jars.index', compact('jars'));
    }

    /**
     * صفحة إنشاء برطمان جديد.
     */
    public function create()
    {
        return view('jars.create');
    }

    /**
     * حفظ برطمان جديد مع share_token عشوائي وآمن.
     */
    public function store(StoreJarRequest $request)
    {
        $jar = Auth::user()->jars()->create([
            'title'         => $request->validated()['title'],
            'receiver_name' => $request->validated()['receiver_name'],
            'theme'         => $request->validated()['theme'] ?? 'default',
            'share_token'   => $this->generateUniqueShareToken(),
        ]);

        return redirect()
            ->route('jars.show', $jar)
            ->with('success', 'تم إنشاء البرطمان بنجاح 🎉');
    }

    /**
     * عرض تفاصيل البرطمان والرسائل الموجودة بداخله.
     */
    public function show(Jar $jar)
    {
        $this->authorize('view', $jar);

        $jar->load('messages');

        return view('jars.show', compact('jar'));
    }

    /**
     * حذف برطمان (وكل رسائله عبر cascade delete في قاعدة البيانات).
     */
    public function destroy(Jar $jar)
    {
        $this->authorize('delete', $jar);

        $jar->delete();

        return redirect()
            ->route('jars.index')
            ->with('success', 'تم حذف البرطمان');
    }

    /**
     * توليد share_token عشوائي وفريد وآمن.
     */
    private function generateUniqueShareToken(): string
    {
        do {
            $token = Str::random(32);
        } while (Jar::where('share_token', $token)->exists());

        return $token;
    }
}
