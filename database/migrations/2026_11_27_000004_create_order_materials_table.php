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
        Schema::create('order_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('event_type', 50)->default('wedding');
            $table->string('bride_name')->nullable();
            $table->string('groom_name')->nullable();
            $table->json('event_dates')->nullable();
            $table->json('locations')->nullable();
            $table->text('custom_text')->nullable();
            $table->string('music_preference')->nullable();
            $table->boolean('is_complete')->default(false)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_materials');
    }
};
