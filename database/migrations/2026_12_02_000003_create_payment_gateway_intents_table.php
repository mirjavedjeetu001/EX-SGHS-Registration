<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payment_gateway_intents')) {
            return;
        }

        Schema::create('payment_gateway_intents', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 120)->unique();
            $table->string('payment_type', 40)->index();
            $table->decimal('amount', 10, 2);
            $table->json('context')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->string('transaction_id', 120)->nullable();
            $table->string('payment_method', 80)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_gateway_intents');
    }
};
