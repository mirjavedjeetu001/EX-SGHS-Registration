<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->enum('message_type', ['text', 'image', 'file'])->default('text')->after('message');
            $table->string('attachment_url')->nullable()->after('message_type');
            $table->timestamp('read_at')->nullable()->after('is_read');
            $table->unsignedBigInteger('deleted_by')->nullable()->after('read_at');
            $table->timestamp('deleted_at')->nullable()->after('deleted_by');
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->dropColumn(['message_type', 'attachment_url', 'read_at', 'deleted_by', 'deleted_at']);
        });
    }
};
