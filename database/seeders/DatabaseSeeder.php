<?php

namespace Database\Seeders;

use App\Models\Jar;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * تشغيل عملية تعبئة قاعدة البيانات ببيانات تجريبية.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $jar = Jar::create([
            'user_id' => $user->id,
            'title' => 'ذكرياتنا الجميلة',
            'receiver_name' => 'سارة',
            'share_token' => Str::random(32),
            'theme' => 'default',
        ]);

        Message::insert([
            ['jar_id' => $jar->id, 'content' => 'أول يوم قابلتك فيه غيّر حياتي.', 'is_opened' => false, 'created_at' => now(), 'updated_at' => now()],
            ['jar_id' => $jar->id, 'content' => 'ضحكتك أجمل صوت سمعته في حياتي.', 'is_opened' => false, 'created_at' => now(), 'updated_at' => now()],
            ['jar_id' => $jar->id, 'content' => 'شكرًا لأنك دائمًا بجانبي.', 'is_opened' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
        DailyTitle::insert([
            ['title' => 'wow','created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
