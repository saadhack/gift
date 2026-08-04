<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jar extends Model
{
    use HasFactory;
    
    protected function casts(): array
{
    return [
        'last_opened_at' => 'datetime',
    ];
}
    

    protected $fillable = [
        'user_id',
        'title',
        'receiver_name',
        'share_token',
        'theme',
        'last_opened_at',
        'daily_title_id',
        'title_updated_at'
    ];

    /**
     * صاحب البرطمان.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function dailyTitle()
    {
        return $this->belongsTo(dailyTitle::class);
    }

    /**
     * كل رسائل البرطمان.
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
    public function updateDailyTitle()
{
    if ($this->title_updated_at == now()->toDateString()) {
        return;
    }

    $lastTitleId = $this->daily_title_id;

    $newTitle = DailyTitle::where('id', '!=', $lastTitleId)
        ->inRandomOrder()
        ->first();

    if ($newTitle) {
        $this->update([
            'daily_title_id' => $newTitle->id,
            'title_updated_at' => now()->toDateString(),
        ]);
    }
}

    /**
     * الرسائل التي لم تُفتح بعد فقط.
     */
    public function unopenedMessages()
    {
        return $this->messages()->where('is_opened', false);
    }
}
