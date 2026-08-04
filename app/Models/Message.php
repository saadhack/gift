<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'jar_id',
        'content',
        'is_opened',
        'opened_at',
    ];

    protected function casts(): array
    {
        return [
            'is_opened' => 'boolean',
            'opened_at' => 'datetime',
        ];
    }

    /**
     * البرطمان الذي تنتمي إليه الرسالة.
     */
    public function jar()
    {
        return $this->belongsTo(Jar::class);
    }
}
