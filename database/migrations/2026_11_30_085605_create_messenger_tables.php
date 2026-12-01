<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | CONVERSATIONS
        |--------------------------------------------------------------------------
        | Menyimpan percakapan pribadi maupun grup.
        */
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // direct = percakapan pribadi, group = percakapan grup
            $table->string('type', 20)->default('direct');

            // Nama hanya digunakan untuk percakapan grup
            $table->string('name')->nullable();

            // Kunci unik pasangan user, contoh: 5:12
            $table->string('direct_key', 50)->nullable()->unique();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('type');
        });

        /*
        |--------------------------------------------------------------------------
        | CONVERSATION USER
        |--------------------------------------------------------------------------
        | Relasi anggota percakapan dengan user.
        */
        Schema::create('conversation_user', function (Blueprint $table) {
            $table->foreignId('conversation_id')
                ->constrained('conversations')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Penanda pesan terakhir yang sudah dibaca user
            $table->timestamp('last_read_at')->nullable();

            $table->timestamps();

            $table->primary(['conversation_id', 'user_id']);

            $table->index(['user_id', 'conversation_id']);
        });

        /*
        |--------------------------------------------------------------------------
        | MESSAGES
        |--------------------------------------------------------------------------
        | Menyimpan isi pesan dan informasi lampiran.
        */
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('conversation_id')
                ->constrained('conversations')
                ->cascadeOnDelete();

            $table->foreignId('sender_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // text, image, file
            $table->string('type', 20)->default('text');

            $table->longText('body')->nullable();

            $table->string('attachment')->nullable();
            $table->string('attachment_name')->nullable();
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('size')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['conversation_id', 'created_at']);
            $table->index(['sender_id', 'created_at']);
        });

        /*
        |--------------------------------------------------------------------------
        | MESSAGE READS
        |--------------------------------------------------------------------------
        | Status baca per pesan dan per penerima.
        */
        Schema::create('message_reads', function (Blueprint $table) {
            $table->foreignId('message_id')
                ->constrained('messages')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->primary(['message_id', 'user_id']);
            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_reads');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversation_user');
        Schema::dropIfExists('conversations');
    }
};
