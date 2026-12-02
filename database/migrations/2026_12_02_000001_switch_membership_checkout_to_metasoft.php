<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $now = now();
        $settings = [
            ['payment_enabled', '0', 'boolean', 'Enable or disable ShurjoPay for membership registration'],
            ['metasoft_enabled', '0', 'boolean', 'Enable or disable MetaSoft Pay for membership registration'],
            ['registration_payment_gateway', 'metasoft', 'string', 'Active membership registration payment gateway'],
            ['metasoft_api_base_url', 'https://pay.metasoftinfo.com/api/v1', 'string', 'MetaSoft Pay API base URL'],
            ['metasoft_gateway', 'shurjopay', 'string', 'Provider enabled for this merchant in MetaSoft Pay'],
        ];

        foreach ($settings as [$key, $value, $type, $description]) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'type' => $type, 'description' => $description, 'updated_at' => $now]
            );
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')->where('key', 'payment_enabled')->update([
            'value' => '1',
            'type' => 'boolean',
            'description' => 'Enable or disable payment gateway',
            'updated_at' => now(),
        ]);
        DB::table('settings')->where('key', 'registration_payment_gateway')->update([
            'value' => 'shurjopay',
            'updated_at' => now(),
        ]);
    }
};
