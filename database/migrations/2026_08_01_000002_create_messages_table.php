<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jar_id')
                ->constrained()
                ->onDelete('cascade');

            $table->text('content');
            $table->boolean('is_opened')->default(false);
            $table->timestamp('opened_at')->nullable();
            $table->timestamps();

            $table->index(['jar_id', 'is_opened']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
