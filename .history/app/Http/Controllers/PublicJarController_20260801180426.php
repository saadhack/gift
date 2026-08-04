<?php

namespace App\Http\Controllers;

use App\Models\Jar;

class PublicJarController extends Controller
{
    /**
     * عرض صفحة البرطمان للشخص الذي لديه الرابط (بدون تسجيل دخول).
     */
    public function show(Jar $jar)
    {
        $remaining = $jar->unopenedMessages()->count();

        return view('public.jar', compact('jar', 'remaining'));
    }

    /**
     * اختيار رسالة عشوائية غير مفتوحة وتحديث حالتها.
     */
    public function draw(Jar $jar)
    {
        $message = $jar->unopenedMessages()->inRandomOrder()->first();

        if (! $message) {
            return back()->with('empty', true);
        }

        $message->update([
            'is_opened' => true,
            'opened_at' => now(),
        ]);

        return redirect()
            ->route('jar.public', $jar->share_token)
            ->with('message', $message);
    }
}
