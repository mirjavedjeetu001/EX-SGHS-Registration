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
        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'guest_enabled')) {
                $table->boolean('guest_enabled')->default(false);
            }
            if (!Schema::hasColumn('events', 'guest_fee')) {
                $table->decimal('guest_fee', 10, 2)->default(0);
            }
            if (!Schema::hasColumn('events', 'max_guests')) {
                $table->integer('max_guests')->default(10);
            }
            if (!Schema::hasColumn('events', 'guest_label')) {
                $table->string('guest_label')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['guest_enabled', 'guest_fee', 'max_guests', 'guest_label']);
        });
    }
};
