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
        Schema::table('event_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('event_registrations', 'token')) {
                $table->string('token', 20)->nullable()->unique();
            }
            if (!Schema::hasColumn('event_registrations', 'guest_count')) {
                $table->integer('guest_count')->default(0);
            }
            if (!Schema::hasColumn('event_registrations', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->default(0);
            }
            if (!Schema::hasColumn('event_registrations', 'payment_status')) {
                $table->string('payment_status')->default('pending');
            }
            if (!Schema::hasColumn('event_registrations', 'token_sent_at')) {
                $table->timestamp('token_sent_at')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropColumn(['token', 'guest_count', 'total_amount', 'payment_status', 'token_sent_at']);
        });
    }
};
