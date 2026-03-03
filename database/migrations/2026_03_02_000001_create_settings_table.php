<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, boolean, integer, float, json
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            [
                'key' => 'registration_enabled',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Enable or disable membership registration',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'registration_amount',
                'value' => '100',
                'type' => 'integer',
                'description' => 'Membership registration fee amount in BDT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'registration_product',
                'value' => 'ID Card',
                'type' => 'string',
                'description' => 'Product name for registration',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'gateway_charge',
                'value' => '2.5',
                'type' => 'float',
                'description' => 'Payment gateway charge percentage',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
