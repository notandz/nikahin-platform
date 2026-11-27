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
        Schema::create('invitation_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->cascadeOnDelete();
            $table->string('file_type', 30)->default('image'); // 'image', 'audio', 'video'
            $table->string('original_name', 255);
            $table->string('storage_disk', 50)->default('public');
            $table->string('file_path', 500);
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->string('mime_type', 100);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitation_media');
    }
};
