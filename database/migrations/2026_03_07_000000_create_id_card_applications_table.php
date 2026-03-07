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
        Schema::create('id_card_applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->string('user_id', 50)->nullable(); // EXSGHS ID
            $table->string('phone', 15);
            $table->string('name')->nullable();
            $table->decimal('amount', 10, 2)->default(100);
            $table->string('order_id', 100)->nullable();
            $table->string('payment_status', 20)->default('pending'); // pending, paid, failed
            $table->string('application_status', 20)->default('pending'); // pending, generated
            $table->text('remark')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
            
            $table->index('phone');
            $table->index('student_id');
            $table->index('application_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('id_card_applications');
    }
};
