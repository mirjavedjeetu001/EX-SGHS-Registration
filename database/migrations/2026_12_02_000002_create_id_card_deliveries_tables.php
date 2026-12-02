<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('id_card_deliveries', function (Blueprint $table) {
            $table->id();
            $table->date('delivery_date')->index();
            $table->string('title', 120);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('id_card_delivery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->constrained('id_card_deliveries')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('status', 32)->default('pending')->index();
            $table->text('status_note')->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('sms_sent_at')->nullable();
            $table->string('sms_result', 500)->nullable();
            $table->timestamps();
            $table->unique(['delivery_id', 'student_id']);
            $table->index(['student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('id_card_delivery_items');
        Schema::dropIfExists('id_card_deliveries');
    }
};
