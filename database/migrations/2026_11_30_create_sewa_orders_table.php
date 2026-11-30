<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sewa_orders', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('package',80); $table->unsignedSmallInteger('duration_days');
            $table->text('note')->nullable();
            $table->string('status',32)->default('pending_payment');
            $table->timestamp('activated_at')->nullable(); $table->timestamps();
            $table->index(['user_id','status']);
        });
    }
    public function down(): void { Schema::dropIfExists('sewa_orders'); }
};
