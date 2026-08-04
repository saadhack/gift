<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Jar;
use App\Models\Message;

class MessageController extends Controller
{
    /**
     * إضافة رسالة جديدة للبرطمان.
     */
    public function store(StoreMessageRequest $request, Jar $jar)
    {
        $this->authorize('update', $jar);

        $jar->messages()->create([
            'content' => $request->validated()['content'],
        ]);

        return redirect()
            ->route('jars.show', $jar)
            ->with('success', 'تمت إضافة الرسالة 💌');
    }

    /**
     * حذف رسالة من البرطمان.
     */
    public function destroy(Jar $jar, Message $message)
    {
        $this->authorize('update', $jar);

        abort_if($message->jar_id !== $jar->id, 404);

        $message->delete();

        return redirect()
            ->route('jars.show', $jar)
            ->with('success', 'تم حذف الرسالة');
    }
}
