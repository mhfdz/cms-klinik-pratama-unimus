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
        Schema::create('contents', function (Blueprint $table) {
            $table->id();

            // Informasi Konten
            $table->string('title');
            $table->text('description')->nullable();

            // Platform
            $table->enum('platform', [
                'Instagram',
                'TikTok',
                'Facebook',
                'YouTube',
                'Website',
                'Lainnya'
            ]);

            // Jenis Konten
            $table->enum('content_type', [
                'Poster',
                'Feed',
                'Carousel',
                'Story',
                'Reels',
                'Video'
            ]);

            // Penanggung Jawab
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Workflow Utama
            $table->enum('status', [
                'Ide',
                'Desain',
                'Revisi',
                'Siap Upload',
                'Published'
            ])->default('Ide');

            // Status Desain
            $table->enum('design_status', [
                'Belum Dikerjakan',
                'Sedang Desain',
                'Revisi',
                'Final'
            ])->default('Belum Dikerjakan');

            // Deadline Desain
            $table->date('design_deadline')->nullable();

            // Status Upload
            $table->enum('upload_status', [
                'Belum Upload',
                'Terjadwal',
                'Sudah Upload'
            ])->default('Belum Upload');

            // Jadwal Posting
            $table->date('posting_date');
            $table->time('posting_time')->nullable();

            // Link setelah diposting
            $table->string('post_url')->nullable();

            // Thumbnail / File Cover
            $table->string('thumbnail')->nullable();

            // Catatan
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};