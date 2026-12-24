<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('type', 20);
            $table->date('date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_completed')->default(false);
            $table->text('notes')->nullable();
            $table->json('participants')->nullable();
            $table->timestamps();

            $table->index(['date', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
