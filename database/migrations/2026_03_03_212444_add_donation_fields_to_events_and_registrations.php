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
        // Add donation settings to events table
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('donation_enabled')->default(false)->after('guest_label');
            $table->string('donation_title', 200)->nullable()->after('donation_enabled');
        });

        // Add donation amount to event registrations table
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->decimal('donation_amount', 10, 2)->default(0)->after('total_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['donation_enabled', 'donation_title']);
        });

        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropColumn('donation_amount');
        });
    }
};
