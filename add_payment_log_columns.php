<?php
/**
 * Run this script to add missing columns to payment_logs table
 * Usage: php add_payment_log_columns.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

echo "Checking payment_logs table columns...\n";

$columnsToAdd = [
    'payment_type' => "ALTER TABLE payment_logs ADD COLUMN payment_type VARCHAR(50) NULL AFTER payment_status",
    'event_id' => "ALTER TABLE payment_logs ADD COLUMN event_id BIGINT UNSIGNED NULL AFTER payment_type",
    'registration_created' => "ALTER TABLE payment_logs ADD COLUMN registration_created TINYINT(1) DEFAULT 0 AFTER event_id",
    'error_message' => "ALTER TABLE payment_logs ADD COLUMN error_message TEXT NULL AFTER registration_created"
];

foreach ($columnsToAdd as $column => $sql) {
    try {
        if (!Schema::hasColumn('payment_logs', $column)) {
            DB::statement($sql);
            echo "✓ Added column: {$column}\n";
        } else {
            echo "- Column already exists: {$column}\n";
        }
    } catch (Exception $e) {
        echo "✗ Error adding {$column}: " . $e->getMessage() . "\n";
    }
}

echo "\nDone!\n";
