<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('meeting_point_id')->constrained('meeting_points')->restrictOnDelete();
            $table->enum('status', ['pending', 'confirmed', 'processing', 'completed', 'cancelled', 'rejected'])->default('pending');
            $table->decimal('total_price', 15, 2)->default(0);
            $table->text('note')->nullable();
            $table->dateTime('meet_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
