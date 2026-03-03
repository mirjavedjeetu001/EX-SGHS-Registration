<?php
// Production index.php for reg.ex-students-sghs.org
// Updated: 2026-03-01 v5 - with cache busting

// Force revalidation
clearstatcache(true);

// Check for cache clear request
if (isset($_GET['clear_cache_now'])) {
    $results = [];
    
    // Try opcache_invalidate for views
    $basePath = '/home/exsghs/subdomainmainfile';
    $viewFile = $basePath . '/resources/views/Home/Index.blade.php';
    
    if (function_exists('opcache_invalidate')) {
        $results['view_invalidate'] = opcache_invalidate($viewFile, true);
    }
    
    // Try full reset
    if (function_exists('opcache_reset')) {
        $results['opcache_reset'] = opcache_reset();
    }
    
    // Clear Laravel view cache
    $viewCache = $basePath . '/storage/framework/views';
    if (is_dir($viewCache)) {
        foreach (glob($viewCache . '/*.php') as $file) {
            unlink($file);
        }
        $results['view_cache_cleared'] = true;
    }
    
    header('Content-Type: application/json');
    echo json_encode($results, JSON_PRETTY_PRINT);
    exit;
}

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$basePath = '/home/exsghs/subdomainmainfile';

if (file_exists($maintenance = $basePath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $basePath.'/vendor/autoload.php';

$app = require_once $basePath.'/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
