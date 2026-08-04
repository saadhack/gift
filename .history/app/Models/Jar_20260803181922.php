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
    ];

    /**
     * صاحب البرطمان.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * كل رسائل البرطمان.
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * الرسائل التي لم تُفتح بعد فقط.
     */
    public function unopenedMessages()
    {
        return $this->messages()->where('is_opened', false);
    }
}
