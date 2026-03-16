<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/plain');

$base = '/home/exsghs/public_html';
require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PaymentLog;
use Illuminate\Support\Facades\DB;

echo "=== Current Stats ===\n";
$stats = DB::table('payment_logs')
    ->select('payment_status', DB::raw('COUNT(*) as count'))
    ->groupBy('payment_status')
    ->get();
foreach ($stats as $s) {
    echo "- {$s->payment_status}: {$s->count}\n";
}

// 1. Find and remove duplicate failed logs (keep only the first one per order_id)
echo "\n=== Cleaning Duplicate Failed Logs ===\n";
$duplicates = DB::select("
    SELECT order_id, COUNT(*) as cnt, MIN(id) as first_id 
    FROM payment_logs 
    WHERE payment_status = 'failed' 
    GROUP BY order_id 
    HAVING cnt > 1
");

$removed = 0;
foreach ($duplicates as $dup) {
    $deleted = DB::table('payment_logs')
        ->where('order_id', $dup->order_id)
        ->where('payment_status', 'failed')
        ->where('id', '!=', $dup->first_id)
        ->delete();
    echo "Removed $deleted duplicates for: {$dup->order_id}\n";
    $removed += $deleted;
}
echo "Total removed: $removed duplicate failed logs\n";

// 2. Show updated stats
echo "\n=== Final Stats ===\n";
$stats = DB::table('payment_logs')
    ->select('payment_status', DB::raw('COUNT(*) as count'))
    ->groupBy('payment_status')
    ->get();
foreach ($stats as $s) {
    echo "- {$s->payment_status}: {$s->count}\n";
}

echo "\n=== Done ===\n";
