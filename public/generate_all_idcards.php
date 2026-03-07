<?php
/**
 * Bulk ID Card Generator Script
 * Run directly via URL: https://ex-students-sghs.org/generate_all_idcards.php
 */

set_time_limit(0); // No time limit
ini_set('memory_limit', '1024M');
ignore_user_abort(true); // Continue even if user closes browser

// Bootstrap Laravel
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\students;
use Illuminate\Support\Facades\App;

header('Content-Type: text/plain');

echo "Starting ID Card Generation...\n";
ob_flush();
flush();

// Get batch folder
$path = 'bulk_' . date('Ymd');
$fullPath = public_path('idcard/' . $path);

if (!file_exists($fullPath)) {
    mkdir($fullPath, 0755, true);
}

// Get existing cards in all folders
$existingCards = [];
$idcardPath = public_path('idcard');
if (is_dir($idcardPath)) {
    $folders = glob($idcardPath . '/*', GLOB_ONLYDIR);
    foreach ($folders as $folder) {
        $files = glob($folder . '/*.jpg');
        foreach ($files as $file) {
            $basename = pathinfo($file, PATHINFO_FILENAME);
            $existingCards[$basename] = true;
        }
    }
}

echo "Found " . count($existingCards) . " existing ID cards\n";
ob_flush();
flush();

// Get all active members
$members = students::select([
    'id', 'Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath'
])->whereStatus(true)
 ->whereNotNull('UserId')
 ->where('UserId', '!=', '')
 ->orderBy('id')
 ->get();

echo "Total members: " . $members->count() . "\n";
ob_flush();
flush();

$generated = 0;
$skipped = 0;
$failed = 0;
$counter = 0;

foreach ($members as $student) {
    $counter++;
    
    // Skip if already exists
    if (isset($existingCards[$student->UserId])) {
        $skipped++;
        continue;
    }
    
    try {
        $snappy = App::make('snappy.image');
        $html = view('Admin.id-card.generator', compact('student'))->render();
        $nameImage = $student->UserId . '.jpg';
        
        // Generate with lower quality for speed
        $snappy->generateFromHtml($html, $fullPath . '/' . $nameImage, [
            'width' => 1,
            'quality' => 60,
        ]);
        
        $generated++;
        
        // Progress every 50 cards
        if ($generated % 50 == 0) {
            echo "Generated: $generated, Skipped: $skipped, Failed: $failed, Processed: $counter/" . $members->count() . "\n";
            ob_flush();
            flush();
        }
        
    } catch (\Exception $e) {
        $failed++;
        if ($failed <= 20) {
            echo "Error [{$student->UserId}]: " . substr($e->getMessage(), 0, 100) . "\n";
        }
    }
}

echo "\n=== COMPLETE ===\n";
echo "Total processed: " . $members->count() . "\n";
echo "Generated: $generated\n";
echo "Skipped (already existed): $skipped\n";
echo "Failed: $failed\n";
echo "All files saved to: idcard/$path/\n";
