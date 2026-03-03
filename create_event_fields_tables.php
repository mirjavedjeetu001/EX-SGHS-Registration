<?php
/**
 * Creates event_fields and event_field_values tables.
 * Run once: https://ex-students-sghs.org/create_event_fields_tables.php
 * DELETE after running!
 */

// Bootstrap Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle($request = Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "<pre>\n=== Creating Event Fields Tables ===\n\n";

try {
    if (!Schema::hasTable('event_fields')) {
        DB::statement("
            CREATE TABLE `event_fields` (
                `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
                `event_id` int(10) UNSIGNED NOT NULL,
                `label` varchar(255) NOT NULL,
                `type` enum('text','number','email','textarea','select','radio','checkbox','file','date') NOT NULL DEFAULT 'text',
                `options` json DEFAULT NULL COMMENT 'JSON array for select/radio/checkbox options',
                `placeholder` varchar(255) DEFAULT NULL,
                `is_required` tinyint(1) NOT NULL DEFAULT 0,
                `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
                `is_active` tinyint(1) NOT NULL DEFAULT 1,
                `created_at` timestamp NULL DEFAULT NULL,
                `updated_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `event_fields_event_id_index` (`event_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        echo "✓ Created table: event_fields\n";
    } else {
        echo "- Table event_fields already exists\n";
    }

    if (!Schema::hasTable('event_field_values')) {
        DB::statement("
            CREATE TABLE `event_field_values` (
                `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
                `event_registration_id` bigint(20) UNSIGNED NOT NULL,
                `event_field_id` bigint(20) UNSIGNED NOT NULL,
                `value` text DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT NULL,
                `updated_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `efv_registration_id_index` (`event_registration_id`),
                KEY `efv_field_id_index` (`event_field_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        echo "✓ Created table: event_field_values\n";
    } else {
        echo "- Table event_field_values already exists\n";
    }

    echo "\n=== Done! ===\n";
    echo "⚠️  DELETE this file now!\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "</pre>";
