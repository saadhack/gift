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

       $canOpen = !(
        $jar->last_opened_at &&
        $jar->last_opened_at->isToday()
    );
    $jar->updateDailyTitle();

    return view('public.jar', compact(
        'jar',
        'remaining',
        'canOpen'
    ));
    }

    /**
     * اختيار رسالة عشوائية غير مفتوحة وتحديث حالتها.
     */
    public function draw(Jar $jar)
{
    if (
        $jar->last_opened_at &&
        $jar->last_opened_at->isToday()
    ) {
        return back()->with(
            'wait_until',
            $jar->last_opened_at->copy()->addDay()->startOfDay()
        );
    }

    $message = $jar->unopenedMessages()
        ->inRandomOrder()
        ->first();

    if (! $message) {
        return back()->with('empty', true);
    }

    $message->update([
        'is_opened' => true,
        'opened_at' => now(),
    ]);

    $jar->update([
        'last_opened_at' => now(),
    ]);

    return redirect()
        ->route('jar.public', $jar->share_token)
        ->with('message', $message);
}
}
