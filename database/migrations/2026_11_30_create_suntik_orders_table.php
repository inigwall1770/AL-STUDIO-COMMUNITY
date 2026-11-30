<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('suntik_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('platform');      // tiktok, instagram, whatsapp, roblox
            $table->string('type');          // followers, like, viewers, pengikut
            $table->unsignedInteger('qty');
            $table->unsignedInteger('price');
            $table->string('target');        // username / link
            $table->enum('status', [
                'pending_payment',
                'paid',
                'processing',
                'done',
                'failed',
            ])->default('pending_payment');
            $table->unsignedSmallInteger('eta_minutes')->default(0);
            $table->unsignedTinyInteger('progress')->default(0); // 0-100
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['user_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suntik_orders');
    }
};
