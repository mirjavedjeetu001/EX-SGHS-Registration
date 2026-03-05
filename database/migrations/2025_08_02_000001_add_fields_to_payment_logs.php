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
        Schema::table('payment_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_logs', 'payment_type')) {
                $table->string('payment_type')->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('payment_logs', 'event_id')) {
                $table->unsignedBigInteger('event_id')->nullable()->after('payment_type');
            }
            if (!Schema::hasColumn('payment_logs', 'registration_created')) {
                $table->boolean('registration_created')->default(false)->after('event_id');
            }
            if (!Schema::hasColumn('payment_logs', 'error_message')) {
                $table->text('error_message')->nullable()->after('registration_created');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_logs', function (Blueprint $table) {
            $table->dropColumn(['payment_type', 'event_id', 'registration_created', 'error_message']);
        });
    }
};
