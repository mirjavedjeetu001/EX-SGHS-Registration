<?php
header('Content-Type: text/plain');
$base = '/home/exsghs/public_html';
require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$event = DB::table('events')->where('id', 20)->first();
echo "Event ID: {$event->id}\n";
echo "Title: {$event->title}\n";
echo "Place: {$event->place}\n";
echo "from_date: {$event->from_date}\n";
echo "to_date: {$event->to_date}\n";
echo "from_time: {$event->from_time}\n";
echo "to_time: {$event->to_time}\n";
echo "created_at: {$event->created_at}\n";
