<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\IdCardGeneratorController;
use App\Http\Controllers\IdCardDeliveryController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ManageController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// Fast Bulk ID Card Generation - Temporary Public Route
Route::get('/fast-bulk-idcard', [IdCardGeneratorController::class, 'fastBulkGenerate']);

// List ID card folders for debugging
Route::get('/idcard-folders-list', function() {
    $idcardPath = public_path('idcard');
    $folders = [];
    $total = 0;
    if (is_dir($idcardPath)) {
        $dirs = glob($idcardPath . '/*', GLOB_ONLYDIR);
        foreach ($dirs as $dir) {
            $count = count(glob($dir . '/*.jpg'));
            $folders[basename($dir)] = $count;
            $total += $count;
        }
    }
    return response()->json(['folders' => $folders, 'total' => $total]);
});

// Test one ID card access
Route::get('/test-idcard-path/{userid}', function($userid) {
    $idCardDir = public_path('idcard');
    $folders = \File::directories($idCardDir);
    foreach ($folders as $folder) {
        $folderName = basename($folder);
        $cardPath = $folder . '/' . $userid . '.jpg';
        if (\File::exists($cardPath)) {
            return response()->json([
                'found' => true,
                'path' => 'idcard/' . $folderName . '/' . $userid . '.jpg',
                'url' => url('idcard/' . $folderName . '/' . $userid . '.jpg'),
                'file_exists' => file_exists($cardPath),
                'is_readable' => is_readable($cardPath),
            ]);
        }
    }
    return response()->json(['found' => false, 'searched_folders' => count($folders)]);
});

// Find users without ID cards
Route::get('/find-missing-idcards', function() {
    $idcardPath = public_path('idcard');
    $existingCards = [];
    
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
    
    $missing = \App\Models\students::whereStatus(true)
        ->whereNotNull('UserId')
        ->where('UserId', '!=', '')
        ->get()
        ->filter(function($s) use ($existingCards) {
            return !isset($existingCards[$s->UserId]);
        })
        ->map(function($s) {
            return [
                'id' => $s->id,
                'UserId' => $s->UserId,
                'name' => $s->FullName,
                'has_photo' => !empty($s->FilePath),
            ];
        })
        ->values();
    
    return response()->json([
        'total_existing' => count($existingCards),
        'missing_count' => $missing->count(),
        'missing_users' => $missing
    ]);
});

// Mark ID Card event registrations as generated
Route::get('/mark-idcard-event-as-generated', function() {
    try {
        $results = [];
        
        // Add idcard_generated_at column if not exists
        if (!\Schema::hasColumn('students', 'idcard_generated_at')) {
            DB::statement("ALTER TABLE students ADD COLUMN idcard_generated_at TIMESTAMP NULL AFTER status");
            $results[] = 'Added idcard_generated_at column';
        }
        
        // 50 User IDs from ID Card event registrations
        $userIds = [
            'EXSGHS201556', 'EXSGHS202447', 'EXSGHS2022101', 'EXSGHS2023104', 'EXSGHS201918',
            'EXSGHS2020103', 'EXSGHS202512', 'EXSGHS202515', 'EXSGHS2024133', 'EXSGHS2023101',
            'EXSGHS202399', 'EXSGHS202397', 'EXSGHS202392', 'EXSGHS202394', 'EXSGHS2019118',
            'EXSGHS2014101', 'EXSGHS202386', 'EXSGHS202378', 'EXSGHS201841', 'EXSGHS202384',
            'EXSGHS2016122', 'EXSGHS2024131', 'EXSGHS202122', 'EXSGHS2020102', 'EXSGHS20252',
            'EXSGHS202359', 'EXSGHS202346', 'EXSGHS202458', 'EXSGHS2018115', 'EXSGHS202484',
            'EXSGHS2024171', 'EXSGHS202387', 'EXSGHS202390', 'EXSGHS202027', 'EXSGHS202332',
            'EXSGHS20237', 'EXSGHS2024112', 'EXSGHS2022127', 'EXSGHS2024124', 'EXSGHS202353',
            'EXSGHS202085', 'EXSGHS2024118', 'EXSGHS202150', 'EXSGHS2024107', 'EXSGHS202247',
            'EXSGHS2024115', 'EXSGHS200318', 'EXSGHS202511', 'EXSGHS2020100', 'EXSGHS2019116'
        ];
        
        // Update students - mark ID card as generated
        $updated = DB::table('students')
            ->whereIn('UserId', $userIds)
            ->whereNull('idcard_generated_at')
            ->update(['idcard_generated_at' => now()]);
        
        $results[] = "Marked $updated students as ID card generated";
        
        return implode('<br>', $results);
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Cache clear route - remove after use
Route::get('/run-migration-donation-purpose-2026', function() {
    try {
        DB::statement("ALTER TABLE donations ADD COLUMN purpose VARCHAR(255) NULL AFTER category");
        return 'purpose column added to donations table successfully!';
    } catch (\Exception $e) {
        if (str_contains($e->getMessage(), 'Duplicate')) {
            return 'purpose column already exists.';
        }
        return 'Error: ' . $e->getMessage();
    }
});

Route::get('/run-migration-token-download-2026', function() {
    try {
        DB::statement("ALTER TABLE event_registrations ADD COLUMN token_downloaded_at TIMESTAMP NULL AFTER token");
        return 'token_downloaded_at column added successfully!';
    } catch (\Exception $e) {
        if (str_contains($e->getMessage(), 'Duplicate')) {
            return 'token_downloaded_at column already exists.';
        }
        return 'Error: ' . $e->getMessage();
    }
});

Route::get('/run-migration-category-2026', function() {
    try {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE events ADD COLUMN category TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Event, 2=General' AFTER title");
        return 'Category column added successfully!';
    } catch (\Exception $e) {
        if (str_contains($e->getMessage(), 'Duplicate')) {
            return 'Category column already exists.';
        }
        return 'Error: ' . $e->getMessage();
    }
});

// One-time route to create settings table - run once then remove
Route::get('/run-migration-settings-2026', function() {
    try {
        // Create settings table if it doesn't exist
        DB::statement("
            CREATE TABLE IF NOT EXISTS settings (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `key` VARCHAR(255) NOT NULL UNIQUE,
                value TEXT,
                type VARCHAR(255) DEFAULT 'string',
                description VARCHAR(255),
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Insert default settings if they don't exist
        $now = now();
        $defaults = [
            ['registration_enabled', '1', 'boolean', 'Enable or disable membership registration'],
            ['registration_amount', '100', 'integer', 'Membership registration fee amount in BDT'],
            ['registration_product', 'ID Card', 'string', 'Product name for registration'],
            ['gateway_charge', '2.5', 'float', 'Payment gateway charge percentage'],
        ];

        foreach ($defaults as $setting) {
            DB::table('settings')->insertOrIgnore([
                'key' => $setting[0],
                'value' => $setting[1],
                'type' => $setting[2],
                'description' => $setting[3],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return 'Settings table created and default values inserted successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Add Payment Gateway and SMS Gateway settings - run once
Route::get('/run-migration-gateway-settings-2026', function() {
    try {
        $now = now();
        $defaults = [
            // Payment Gateway Settings
            ['payment_enabled', '1', 'boolean', 'Enable or disable payment gateway'],
            ['payment_username', 'exsatkhira', 'string', 'ShurjoPay merchant username'],
            ['payment_password', '', 'string', 'ShurjoPay merchant password'],
            ['payment_prefix', 'SHS', 'string', 'ShurjoPay order prefix'],
            ['payment_mode', 'live', 'string', 'Payment gateway mode (live/sandbox)'],
            
            // SMS Gateway Settings
            ['sms_enabled', '1', 'boolean', 'Enable or disable SMS gateway'],
            ['sms_provider', 'bulksmsbd', 'string', 'SMS provider name'],
            ['sms_api_key', '', 'string', 'SMS API key'],
            ['sms_sender_id', 'EXSGHS', 'string', 'SMS sender ID'],
            ['sms_on_registration', '1', 'boolean', 'Send SMS on registration'],
            ['sms_on_payment', '1', 'boolean', 'Send SMS on payment success'],
        ];

        foreach ($defaults as $setting) {
            DB::table('settings')->insertOrIgnore([
                'key' => $setting[0],
                'value' => $setting[1],
                'type' => $setting[2],
                'description' => $setting[3],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return 'Payment Gateway and SMS Gateway settings added successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Add Token columns to event_registrations - run once
Route::get('/run-migration-token-2026', function() {
    try {
        $results = [];
        
        // Add token column
        if (!\Schema::hasColumn('event_registrations', 'token')) {
            DB::statement("ALTER TABLE event_registrations ADD COLUMN token VARCHAR(20) NULL UNIQUE AFTER student_id");
            $results[] = 'token column added';
        } else {
            $results[] = 'token column exists';
        }
        
        // Add guest_count column
        if (!\Schema::hasColumn('event_registrations', 'guest_count')) {
            DB::statement("ALTER TABLE event_registrations ADD COLUMN guest_count INT DEFAULT 0 AFTER token");
            $results[] = 'guest_count column added';
        } else {
            $results[] = 'guest_count column exists';
        }
        
        // Add total_amount column
        if (!\Schema::hasColumn('event_registrations', 'total_amount')) {
            DB::statement("ALTER TABLE event_registrations ADD COLUMN total_amount DECIMAL(10,2) DEFAULT 0 AFTER guest_count");
            $results[] = 'total_amount column added';
        } else {
            $results[] = 'total_amount column exists';
        }
        
        // Add payment_status column
        if (!\Schema::hasColumn('event_registrations', 'payment_status')) {
            DB::statement("ALTER TABLE event_registrations ADD COLUMN payment_status VARCHAR(255) DEFAULT 'pending' AFTER total_amount");
            $results[] = 'payment_status column added';
        } else {
            $results[] = 'payment_status column exists';
        }
        
        // Add token_sent_at column
        if (!\Schema::hasColumn('event_registrations', 'token_sent_at')) {
            DB::statement("ALTER TABLE event_registrations ADD COLUMN token_sent_at TIMESTAMP NULL AFTER payment_status");
            $results[] = 'token_sent_at column added';
        } else {
            $results[] = 'token_sent_at column exists';
        }
        
        return 'Token migration complete: ' . implode(', ', $results);
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});


Route::get('/clear-all-cache-now-2026', function() {
    // One-time migration: add category column
    try {
        DB::statement("ALTER TABLE events ADD COLUMN category TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Event, 2=General' AFTER title");
        $migMsg = 'Category column added!';
    } catch (\Exception $e) {
        $migMsg = str_contains($e->getMessage(), 'Duplicate') ? 'Category column already exists.' : 'Migration error: ' . $e->getMessage();
    }

    // Create storage symlink if not exists
    $storageMsg = '';
    try {
        Artisan::call('storage:link');
        $storageMsg = ' | Storage linked.';
    } catch (\Exception $e) {
        $storageMsg = ' | Storage: ' . $e->getMessage();
    }

    if (function_exists('opcache_reset')) {
        opcache_reset();
    }
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    return $migMsg . $storageMsg . ' | All caches cleared at ' . now();
});

// Add columns to payment_logs table for tracking
Route::get('/run-migration-payment-logs-2026', function() {
    try {
        $results = [];
        
        // First, create the table if it doesn't exist
        if (!\Schema::hasTable('payment_logs')) {
            DB::statement("
                CREATE TABLE payment_logs (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    student_id BIGINT UNSIGNED NULL,
                    order_id VARCHAR(255) NULL,
                    transaction_id VARCHAR(255) NULL,
                    full_name VARCHAR(255) NULL,
                    phone_number VARCHAR(255) NULL,
                    email VARCHAR(255) NULL,
                    batch VARCHAR(50) NULL,
                    amount DECIMAL(10,2) DEFAULT 0,
                    gateway_response TEXT NULL,
                    payment_status VARCHAR(50) DEFAULT 'pending',
                    payment_type VARCHAR(50) NULL,
                    event_id BIGINT UNSIGNED NULL,
                    registration_created TINYINT(1) DEFAULT 0,
                    error_message TEXT NULL,
                    payment_method VARCHAR(255) NULL,
                    sp_code VARCHAR(50) NULL,
                    sp_message VARCHAR(255) NULL,
                    bank_status VARCHAR(50) NULL,
                    card_type VARCHAR(50) NULL,
                    ip_address VARCHAR(50) NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $results[] = 'payment_logs table CREATED';
            return 'Payment logs table created successfully!';
        }
        
        if (!\Schema::hasColumn('payment_logs', 'payment_type')) {
            DB::statement("ALTER TABLE payment_logs ADD COLUMN payment_type VARCHAR(50) NULL AFTER payment_status");
            $results[] = 'payment_type added';
        } else {
            $results[] = 'payment_type exists';
        }
        
        if (!\Schema::hasColumn('payment_logs', 'event_id')) {
            DB::statement("ALTER TABLE payment_logs ADD COLUMN event_id BIGINT UNSIGNED NULL AFTER payment_type");
            $results[] = 'event_id added';
        } else {
            $results[] = 'event_id exists';
        }
        
        if (!\Schema::hasColumn('payment_logs', 'registration_created')) {
            DB::statement("ALTER TABLE payment_logs ADD COLUMN registration_created TINYINT(1) DEFAULT 0 AFTER event_id");
            $results[] = 'registration_created added';
        } else {
            $results[] = 'registration_created exists';
        }
        
        if (!\Schema::hasColumn('payment_logs', 'error_message')) {
            DB::statement("ALTER TABLE payment_logs ADD COLUMN error_message TEXT NULL AFTER registration_created");
            $results[] = 'error_message added';
        } else {
            $results[] = 'error_message exists';
        }
        
        return 'Payment logs migration complete: ' . implode(', ', $results);
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

Route::get('/check-events-2026', function() {
    $events = \App\Models\Event::select('id', 'title', 'category', 'is_active', 'is_view_on_web', 'image')->get();
    $out = "Events in DB:\n";
    foreach($events as $e) {
        $imgPath = storage_path('app/public/event/' . $e->image);
        $exists = file_exists($imgPath) ? 'EXISTS' : 'MISSING';
        $out .= "ID:{$e->id} | {$e->title} | cat:{$e->category} | active:{$e->is_active} | web:{$e->is_view_on_web} | img:{$e->image} | {$exists}\n";
    }
    $out .= "\nStorage path: " . storage_path('app/public/event/') . "\n";
    $out .= "Public storage link: " . public_path('storage') . "\n";
    $out .= "Symlink exists: " . (is_link(public_path('storage')) ? 'YES' : 'NO') . "\n";
    $out .= "Symlink target: " . (is_link(public_path('storage')) ? readlink(public_path('storage')) : 'N/A') . "\n";
    return '<pre>' . $out . '</pre>';
});

// Sync event images from storage/app/public/event/ to storage/event/
Route::get('/sync-event-images-2026', function() {
    $srcDir = storage_path('app/public/event/');
    $dstDir = base_path('storage/event/');
    
    // Ensure destination directory exists
    if (!is_dir($dstDir)) {
        mkdir($dstDir, 0755, true);
    }
    
    $copied = [];
    $skipped = [];
    $errors = [];
    
    // Get all image files from source
    $files = glob($srcDir . '*');
    foreach ($files as $srcFile) {
        $filename = basename($srcFile);
        $dstFile = $dstDir . $filename;
        
        if (file_exists($dstFile)) {
            $skipped[] = $filename;
            continue;
        }
        
        if (copy($srcFile, $dstFile)) {
            $copied[] = $filename;
        } else {
            $errors[] = $filename;
        }
    }
    
    $out = "Event Image Sync Report\n";
    $out .= "=======================\n";
    $out .= "Source: $srcDir\n";
    $out .= "Destination: $dstDir\n\n";
    $out .= "Copied: " . count($copied) . " files\n";
    foreach ($copied as $f) $out .= "  - $f\n";
    $out .= "\nSkipped (already exist): " . count($skipped) . " files\n";
    $out .= "\nErrors: " . count($errors) . " files\n";
    foreach ($errors as $f) $out .= "  - $f\n";
    
    return '<pre>' . $out . '</pre>';
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'Index'])->name('home');

// Static Pages
Route::get('/terms-and-condition', function () { return view('pages.terms'); })->name('terms');
Route::get('/contact_us', function () { return view('pages.contact'); })->name('contact');
Route::get('/about_us', function () { return view('pages.about'); })->name('about');

Route::get('/grafik/transaksi/status', [PublicController::class, 'transaksi_status'])->name('transaksi.status');
//Route::get('/', 'App\Http\Controllers\HomeController@Index');
Route::get('/Home', 'App\Http\Controllers\HomeController@Index');
//Route::get('/Registration', 'App\Http\Controllers\StudentRegistrationController@create');
//Route::POST('/addStudent', 'App\Http\Controllers\StudentRegistrationController@store');


// Route::get('/', [HomeController::class, 'Index']);
// Route::get('/Home', [HomeController::class, 'Index']);

/*Route::get('/Registration', [StudentRegistrationController::class, 'create'])->name('registration_page'); */

Route::get('/Membership-form', [StudentRegistrationController::class, 'data_entry'])->name('data_entry');
Route::POST('/DataEntrySubmit', [StudentRegistrationController::class, 'data_submit'])->name('data_submit');

Route::get('/Registration', [PublicController::class, 'reg_end'])->name('registration_page');

//registration end page

/*Route::get('/reg-end', [StudentRegistrationController::class, 'create'])->name('registration_page');*/


Route::POST('/addStudent', [StudentRegistrationController::class, 'store']);
Route::POST('/LoginSubmit', [StudentRegistrationController::class, 'LoginSubmit']);

Route::POST('/destroy', [StudentRegistrationController::class, 'destroy']);
Route::POST('/ProfileCall', [StudentRegistrationController::class, 'ProfileCall']);
Route::POST('/SearchBy', [StudentRegistrationController::class, 'showSearchList']);

//User profile show
// Route::get('/')

//Route::post('payment-gateway','App\Http\Controllers\PaymentGatewayController@initiatePayment');
Route::get('/success-url', [StudentRegistrationController::class, 'verifyPayment']);
Route::get('/registration/success-url', [StudentRegistrationController::class, 'verifyPayment']); // Alias for payment gateway redirect
Route::get('/metasoft-payment-return', [StudentRegistrationController::class, 'metasoftMembershipReturn'])
    ->middleware('throttle:20,1')
    ->name('metasoft.membership.return');
//Route::get('success-url', 'App\Http\Controllers\StudentRegistrationController@verifyPayment');
Route::POST('/updateStudent', [StudentRegistrationController::class, 'edit']);
//***
//Teacher Registration form view
Route::get('/teacher-registration', [TeacherController::class, 'create_form'])->name('teacher_form');
//teacher registration form submit
Route::post('/confirm-registration', [TeacherController::class, 'teacher_create'])->name('teacher_create');


//success page for teacher
Route::get('/registration-confirmation', [TeacherController::class, 'success_message'])->name('success_message');
//Teacher public view
Route::get('/public/teacher/view', [TeacherController::class, 'public_teacher'])->name('public_teacher');


//Admin Dashboard view
Route::get('/admin', [AdminController::class, 'dashboard_index'])->name('dashboard_index');
//Student registration report
Route::get('/Registration-report', [AdminController::class, 'registration_report'])->name('registration_report');
//Edit registered student
Route::get('/registered-student-edit/{id}', [AdminController::class, 'student_edit'])->name('student_edit');
//Student detail for making BR
Route::get('/registered-student-detail-for-BR', [AdminController::class, 'student_detail'])->name('student_detail');
//Edit br status
Route::get('/edit-br-status/{id}', [AdminController::class, 'edit_br_status'])->name('edit_br_status');
//update status
Route::post('/br-status-update', [AdminController::class, 'br_status_update'])->name('br_status_update');
//AJAX update BR status
Route::post('/update-br-status-ajax', [AdminController::class, 'update_br_status_ajax'])->name('update_br_status_ajax');
//Edit registered student
Route::get('/registered-student-edit/{id}', [AdminController::class, 'student_edit'])->name('student_edit');
//Update registered student info
Route::post('/registered-student-update', [AdminController::class, 'registered_student_update'])->name('registered_student_update');
//Delete registered student
Route::get('/registered-student-delete/{id}', [AdminController::class, 'registered_student_delete'])->name('registered_student_delete');

//Teachers infor view
Route::get('/techers-information', [AdminController::class, 'teachers_info'])->name('teachers_info');
//Teacher delete
Route::get('/teacher/delete/{Id}', [AdminController::class, 'teacher_delete'])->name('teacher_delete');

//user info view for Admin
Route::get('/user-info', [AdminController::class, 'user_info'])->name('user_info');
//Add new user form view
Route::get('/create-user-form', [AdminController::class, 'add_newUser_form'])->name('add_newUser_form');
//Create new user
Route::post('/create-newUser', [AdminController::class, 'create_user'])->name('create_user');
//Edit User
Route::get('/user/edit/{id}', [AdminController::class, 'user_edit'])->name('user_edit');
//Update user info
Route::post('/user/update', [AdminController::class, 'user_update'])->name('user_update');
//User delete
Route::get('/user/delete/{id}', [AdminController::class, 'user_delete'])->name('user_delete');

//Donation report view
Route::get('/donation-report', [AdminController::class, 'donation_report'])->name('donation_report');

// Admin Donation Add Feature
Route::get('/admin/donation/add', [AdminController::class, 'admin_add_donation'])->name('admin_add_donation');
Route::get('/admin/donation/get-members', [AdminController::class, 'admin_get_members_by_batch'])->name('admin_get_members_by_batch');
Route::post('/admin/donation/submit', [AdminController::class, 'admin_donation_submit'])->name('admin_donation_submit');

// Advertisement Management Routes
Route::get('/admin/advertisements', [AdminController::class, 'advertisement_list'])->name('advertisement_list');
Route::get('/admin/advertisement/create', [AdminController::class, 'advertisement_create'])->name('advertisement_create');
Route::post('/admin/advertisement/store', [AdminController::class, 'advertisement_store'])->name('advertisement_store');
Route::get('/admin/advertisement/edit/{id}', [AdminController::class, 'advertisement_edit'])->name('advertisement_edit');
Route::post('/admin/advertisement/update', [AdminController::class, 'advertisement_update'])->name('advertisement_update');
Route::get('/admin/advertisement/delete/{id}', [AdminController::class, 'advertisement_delete'])->name('advertisement_delete');
Route::get('/admin/advertisement/toggle/{id}', [AdminController::class, 'advertisement_toggle'])->name('advertisement_toggle');

// Settings Management Routes (Admin only)
Route::get('/admin/settings', [AdminController::class, 'settings_index'])->name('admin.settings');
Route::post('/admin/settings', [AdminController::class, 'settings_update'])->name('admin.settings.update');
Route::post('/admin/settings/toggle-registration', [AdminController::class, 'settings_toggle_registration'])->name('admin.settings.toggle_registration');

// Member Phone Update (Admin only)
Route::get('/admin/phone-update', [AdminController::class, 'phone_update_view'])->name('admin.phone_update');
Route::post('/admin/phone-update/search', [AdminController::class, 'phone_update_search'])->name('admin.phone_update.search');
Route::post('/admin/phone-update/update', [AdminController::class, 'phone_update_save'])->name('admin.phone_update.save');

// Message Templates (Admin only)
Route::get('/admin/message-templates', [AdminController::class, 'message_templates_view'])->name('admin.message_templates');
Route::post('/admin/message-templates/update', [AdminController::class, 'message_templates_update'])->name('admin.message_templates.update');

// Payment Logs & Recovery (Admin only)
Route::get('/admin/payment-logs', [AdminController::class, 'payment_logs'])->name('admin.payment_logs');
Route::post('/admin/recover-event-payment', [AdminController::class, 'recover_event_payment'])->name('admin.recover_event_payment');
Route::post('/admin/check-pending-payments', [AdminController::class, 'check_pending_payments'])->name('admin.check_pending_payments');
Route::post('/admin/quick-add-event-registration', [AdminController::class, 'quick_add_event_registration'])->name('admin.quick_add_event_registration');
Route::get('/admin/run-payment-log-migration', [AdminController::class, 'run_payment_log_migration'])->name('admin.run_payment_log_migration');

// Incomplete Registrations (Failed Payment) Routes
Route::get('/admin/incomplete-registrations', [AdminController::class, 'incomplete_registrations'])->name('admin.incomplete_registrations');
Route::post('/admin/send-sms-reminder', [AdminController::class, 'send_sms_reminder'])->name('admin.send_sms_reminder');
Route::post('/admin/send-bulk-sms-reminder', [AdminController::class, 'send_bulk_sms_reminder'])->name('admin.send_bulk_sms_reminder');
Route::get('/admin/delete-incomplete/{id}', [AdminController::class, 'delete_incomplete'])->name('admin.delete_incomplete');

// Bulk Event Email Routes
Route::post('/admin/send-bulk-event-emails', [AdminController::class, 'sendBulkEventEmails'])->name('admin.send_bulk_event_emails');
Route::get('/admin/pending-event-emails', [AdminController::class, 'getPendingEventEmails'])->name('admin.pending_event_emails');


Route::get('/Member-login', [StudentRegistrationController::class, 'Login'])->name('member_login');

//User check
Route::post('/login/check', [StudentRegistrationController::class, 'user_check'])->name('user_check');
Route::get('/auth/logout', [StudentRegistrationController::class, 'user_logout'])->name('user_logout');
Route::group(['middleware' => ['AuthCheck']], function () {
    Route::get('/user-dashboard', [StudentRegistrationController::class, 'user_dashboard'])->name('user_dashboard');
    //BR panel
    Route::get('/BR-Dashboard', [StudentRegistrationController::class, 'br_panel'])->name('br_panel');
    //edit student info by BR
    Route::get('/student-info/edit/{id}', [StudentRegistrationController::class, 'student_info_edit_by_br'])->name('student_info_edit_by_br');
    //Update Student info by BR
    Route::post('/br-update-student-info', [StudentRegistrationController::class, 'student_info_update_by_br'])->name('student_info_update_by_br');
    //Br list view
    Route::get('/Br-List', [StudentRegistrationController::class, 'br_list'])->name('br_list');
    //admin list view
    Route::get('/admin-List', [StudentRegistrationController::class, 'admin_list'])->name('admin_list');
    //Member list view
    Route::get('/Member-List', [StudentRegistrationController::class, 'member_list'])->name('member_list');
    //Batchmates view
    Route::get('/batchmates', [StudentRegistrationController::class, 'batchmates'])->name('batchmates');
    //Registration Copy view
    Route::get('/registration-copy', [StudentRegistrationController::class, 'registration_copy'])->name('registration_copy');

    // Member Events — BR sees own batch, Admin sees all
    Route::get('/member-events', [StudentRegistrationController::class, 'member_events'])->name('member_events');
    Route::get('/member-events/data', [StudentRegistrationController::class, 'member_events_data'])->name('member_events_data');
    Route::get('/member-events/print', [StudentRegistrationController::class, 'member_events_print'])->name('member_events_print');

    // Bulk Event Registration — BR/Admin only
    Route::get('/bulk-event-registration', [StudentRegistrationController::class, 'bulk_event_registration'])->name('bulk_event_registration');

    //Manage member info view
    Route::get('/manage-member', [ManageController::class, 'manage_member_view'])->name('manage_member_view');
    //Member status edit
    Route::get('/member/edit/{id}', [ManageController::class, 'edit_member_status'])->name('edit_member_status');
    //Member ststus update
    Route::post('/member-status/update', [ManageController::class, 'member_status_update'])->name('member_status_update');
    //Donation report view for admin
    Route::get('/admin/donation-report', [ManageController::class, 'amdin_donation_report'])->name('amdin_donation_report');
    
    // Member Admin Add Donation
    Route::get('/admin/donation/add-member', [ManageController::class, 'member_admin_add_donation'])->name('member_admin_add_donation');
    Route::get('/admin/donation/get-members-member', [ManageController::class, 'member_admin_get_members'])->name('member_admin_get_members');
    Route::post('/admin/donation/submit-member', [ManageController::class, 'member_admin_donation_submit'])->name('member_admin_donation_submit');

    //SGHS Donation
    Route::get('/sghs-donation', [StudentRegistrationController::class, 'sghs_donation'])->name('sghs_donation');
});

//Public BR List
Route::get('/public/BR', [StudentRegistrationController::class, 'public_br'])->name('public_br');


//Public Admin&Modetarator List
Route::get('/public/admin', [StudentRegistrationController::class, 'public_admin'])->name('public_admin');


//Public Batchwise Registration Chart
Route::get('/batchwise-chart', [PublicController::class, 'batchwise_chart'])->name('batchwise_chart');






//EXSGHS Donation & Sponsorship form view
Route::get('/donation-form', [StudentRegistrationController::class, 'donation_form'])->name('donation_form');
//Donation form submit
Route::post('/donation-form-submit', [StudentRegistrationController::class, 'donation_submit'])->name('donation_submit');
//Payment Error Page
Route::get('/payment-error', [StudentRegistrationController::class, 'payment_error_page'])->name('payment_error_page');
//Verify Donation Payment
Route::get('/verify-donation', [StudentRegistrationController::class, 'verifyDonation'])->name('verifyDonation');
//Donation success page view
Route::get('/donation-success-page', [StudentRegistrationController::class, 'donation_success_page'])->name('donation_success_page');





Route::get('/Admin', function() { return redirect()->route('dashboard_index'); });
Route::POST('/AdminSubmit', function() { return redirect()->route('login'); });

Route::get('/ForgotPasswordView', [StudentRegistrationController::class, 'ForgotPasswordView']);
Route::POST('/ForgotPassword', [StudentRegistrationController::class, 'ForgotPassword']);

Auth::routes();

Route::get('/idcard/generator', [IdCardGeneratorController::class, 'index'])->name('idcard.view');
Route::post('/idcard/generator', [IdCardGeneratorController::class, 'generate'])->name('idcard.generate');
Route::get('/idcard/download/{id}', [IdCardGeneratorController::class, 'download'])->name('idcard.download');
Route::get('/idcard/delete/{id}', [IdCardGeneratorController::class, 'delete'])->name('idcard.delete');

Route::get('/idcard/search', [IdCardGeneratorController::class, 'search'])->name('idcard.search');
Route::get('/idcard/search/result', [IdCardGeneratorController::class, 'result'])->name('idcard.search.result');
Route::get('/idcard/search/result/generator/{id}', [IdCardGeneratorController::class, 'single_generator'])->name('idcard.search.single_generator');
Route::get('/idcard/search/result/bulk', [IdCardGeneratorController::class, 'bulk'])->name('idcard.search.bulk');
Route::get('/idcard/report', [IdCardGeneratorController::class, 'report'])->name('idcard.report');
Route::get('/admin/idcard-deliveries', [IdCardDeliveryController::class, 'index'])->name('admin.idcard_deliveries.index');
Route::post('/admin/idcard-deliveries', [IdCardDeliveryController::class, 'store'])->name('admin.idcard_deliveries.store');
Route::get('/admin/idcard-deliveries/{delivery}', [IdCardDeliveryController::class, 'show'])->name('admin.idcard_deliveries.show');
Route::post('/admin/idcard-deliveries/{delivery}/update', [IdCardDeliveryController::class, 'update'])->name('admin.idcard_deliveries.update');
Route::get('/admin/idcard-deliveries/{delivery}/print', [IdCardDeliveryController::class, 'print'])->name('admin.idcard_deliveries.print');
Route::get('/idcard/download-pending', [IdCardGeneratorController::class, 'downloadPending'])->name('idcard.download_pending');
Route::post('/idcard/mark-incomplete', [IdCardGeneratorController::class, 'markIncomplete'])->name('idcard.mark_incomplete');
Route::post('/idcard/mark-member-incomplete', [IdCardGeneratorController::class, 'markMemberIncomplete'])->name('idcard.mark_member_incomplete');
Route::post('/idcard/generate-from-event', [IdCardGeneratorController::class, 'generateFromEvent'])->name('idcard.generate_from_event');
Route::get('/idcard/regenerate-missing', [IdCardGeneratorController::class, 'regenerateMissing'])->name('idcard.regenerate_missing');

// Create ID Card Applications table (run once)
Route::get('/create-idcard-applications-table', function() {
    try {
        if (\Schema::hasTable('id_card_applications')) {
            return 'id_card_applications table already exists!';
        }
        
        DB::statement("
            CREATE TABLE id_card_applications (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                student_id BIGINT UNSIGNED NULL,
                user_id VARCHAR(50) NULL,
                phone VARCHAR(15) NOT NULL,
                name VARCHAR(255) NULL,
                amount DECIMAL(10,2) DEFAULT 100,
                order_id VARCHAR(100) NULL,
                payment_status VARCHAR(20) DEFAULT 'pending',
                application_status VARCHAR(20) DEFAULT 'pending',
                remark TEXT NULL,
                generated_at TIMESTAMP NULL,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL,
                INDEX idx_phone (phone),
                INDEX idx_student_id (student_id),
                INDEX idx_application_status (application_status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        
        return 'id_card_applications table created successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// ID Card Reapply Routes (Public)
Route::get('/idcard-reapply', [PublicController::class, 'idCardReapplyPage'])->name('idcard.reapply');
Route::post('/idcard-reapply/verify', [PublicController::class, 'idCardReapplyVerify'])->name('idcard.reapply.verify');
Route::post('/idcard-reapply/payment', [PublicController::class, 'idCardReapplyPayment'])->name('idcard.reapply.payment');
Route::get('/idcard-reapply/success', [PublicController::class, 'idCardReapplySuccess'])->name('idcard.reapply.success');
Route::get('/idcard-reapply/callback', [PublicController::class, 'idCardReapplyCallback'])->name('idcard.reapply.callback');

// ID Card Applications Admin Routes
Route::get('/admin/idcard-applications', [AdminController::class, 'idCardApplications'])->name('admin.idcard_applications');
Route::post('/admin/idcard-applications/{id}/generate', [AdminController::class, 'generateIdCardFromApplication'])->name('admin.idcard.generate_from_application');
Route::post('/admin/idcard-applications/{id}/reject', [AdminController::class, 'rejectIdCardApplication'])->name('admin.idcard.reject_application');


// Frontend
Route::get('/events', [PublicController::class, 'events'])->name('events');
Route::get('/events/single/{id}', [PublicController::class, 'event'])->name('event');
Route::get('/events/register/{id}', [PublicController::class, 'register'])->name('event.register');
Route::post('/events/register/{id}', [PublicController::class, 'search'])->name('event.register.search');
Route::post('/events/register/payment/{id}', [PublicController::class, 'payment'])->name('event.payment');
Route::post('/events/register/free/{id}', [PublicController::class, 'freeRegister'])->name('event.free_register');

// Bulk Registration for BR/Admin
Route::get('/events/bulk/members/{id}', [PublicController::class, 'bulkGetMembers'])->name('event.bulk.members');
Route::post('/events/bulk/payment/{id}', [PublicController::class, 'bulkPayment'])->name('event.bulk.payment');
Route::post('/events/bulk/free/{id}', [PublicController::class, 'bulkFreeRegister'])->name('event.bulk.free');
// Route::get('success-url', [PublicController::class, 'verifyPayment'])->name('event.verify.payment');

// Verify Registration Portal
Route::get('/verify-registration', [PublicController::class, 'verifyRegistrationPage'])->name('verify.registration');
Route::post('/verify-registration/send-otp', [PublicController::class, 'sendVerificationOtp'])->name('verify.send_otp');
Route::post('/verify-registration/verify-otp', [PublicController::class, 'verifyOtp'])->name('verify.verify_otp');
Route::post('/verify-registration/record-download', [PublicController::class, 'recordTokenDownload'])->name('verify.record_download');
Route::get('/verify-token/{token}', [PublicController::class, 'verifyToken'])->name('verify.token');

Route::get('/admin/events', [EventController::class, 'index'])->name('event.view');
Route::get('/admin/event', [EventController::class, 'create'])->name('event.create');
Route::post('/admin/event', [EventController::class, 'submit'])->name('event.create__submit');
Route::get('/admin/event/{id}', [EventController::class, 'edit'])->name('event.edit');
Route::post('/admin/event/{id}', [EventController::class, 'update'])->name('event.edit__submit');
Route::get('/admin/event/view/{id}', [EventController::class, 'view'])->name('event.view__one');
Route::put('/admin/event/{id}', [EventController::class, 'status'])->name('event.edit__status');
Route::get('/admin/event/delete/{id}', [EventController::class, 'delete'])->name('event.delete');

Route::get('/admin/events/manual-registration', [EventController::class, 'manualRegistration'])->name('event.manual_registration');
Route::post('/admin/events/manual-registration', [EventController::class, 'manualRegistrationSubmit'])->name('event.manual_registration.submit');
Route::get('/admin/events/manual-registration/search', [EventController::class, 'searchMember'])->name('event.manual_registration.search');
Route::get('/admin/events/manual-registration/check', [EventController::class, 'checkRegistration'])->name('event.manual_registration.check');

Route::get('/admin/events/report', [EventController::class, 'report'])->name('event.report.view');
Route::get('/admin/events/report/fields/{eventId}', [EventController::class, 'reportFields'])->name('event.report.fields');
Route::get('/admin/events/report/data', [EventController::class, 'reportData'])->name('event.report.data');
Route::get('/admin/events/report/result', [EventController::class, 'result'])->name('event.report.result');
Route::get('/admin/events/report/print', [EventController::class, 'print'])->name('event.report.print');
Route::get('/admin/events/report/print-tokens', [EventController::class, 'printTokens'])->name('event.report.print-tokens');

// Registration management (edit/delete from admin)
Route::get('/admin/events/registration/{id}/edit', [EventController::class, 'editRegistration'])->name('event.registration.edit');
Route::post('/admin/events/registration/{id}/update', [EventController::class, 'updateRegistration'])->name('event.registration.update');
Route::delete('/admin/events/registration/{id}/delete', [EventController::class, 'deleteRegistration'])->name('event.registration.delete');


Route::get('/clear', function () {
    Artisan::call('optimize:clear');
    return "Clear All";
});

Route::get('/storage-link', function () {
    $target = '/home/exsghs/subdomainmainfile/storage/app/public';
    $shortcut = '/home/exsghs/public_html/reg/storage';
    symlink($target, $shortcut);
    return 'symlink link done';
});

// Migration route for payment_logs table
Route::get('/migrate-payment-logs', function () {
    $tableName = 'payment_logs';
    
    if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
        return "Table '{$tableName}' already exists!";
    }
    
    \Illuminate\Support\Facades\Schema::create($tableName, function ($table) {
        $table->id();
        $table->unsignedBigInteger('student_id')->nullable();
        $table->string('order_id')->nullable()->index();
        $table->string('transaction_id')->nullable()->index();
        $table->string('full_name')->nullable();
        $table->string('phone_number')->nullable()->index();
        $table->string('email')->nullable();
        $table->string('batch')->nullable();
        $table->decimal('amount', 10, 2)->nullable();
        $table->text('gateway_response')->nullable();
        $table->string('payment_status')->default('pending')->index();
        $table->string('payment_method')->nullable();
        $table->string('sp_code')->nullable();
        $table->string('sp_message')->nullable();
        $table->string('bank_status')->nullable();
        $table->string('card_type')->nullable();
        $table->string('payment_type')->default('membership'); // membership, event, donation
        $table->string('ip_address')->nullable();
        $table->timestamps();
        
        $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
    });
    
    return "Table '{$tableName}' created successfully!";
});

// Payment Logs Admin Routes
Route::get('/admin/payment-logs', [AdminController::class, 'payment_logs'])->name('admin.payment_logs');
Route::get('/admin/payment-logs/export', [AdminController::class, 'payment_logs_export'])->name('admin.payment_logs.export');

// Temporary route for bulk ID card generation - REMOVE AFTER USE
Route::get('/bulk-generate-idcards-batch', function(\Illuminate\Http\Request $request) {
    set_time_limit(120); // 2 minutes max
    ini_set('memory_limit', '256M');
    
    $batchSize = $request->input('batch', 20);
    $startFrom = $request->input('start', 0);
    
    $idCardDir = public_path('idcard');
    
    // Get all existing ID card folders
    $allFolders = [];
    if (\Illuminate\Support\Facades\File::isDirectory($idCardDir)) {
        $allFolders = \Illuminate\Support\Facades\File::directories($idCardDir);
    }
    
    // Build index of existing cards
    $existingCards = [];
    foreach ($allFolders as $folder) {
        $files = \Illuminate\Support\Facades\File::files($folder);
        foreach ($files as $file) {
            $basename = pathinfo($file, PATHINFO_FILENAME);
            $existingCards[$basename] = true;
        }
    }
    
    // Get all active members
    $members = \App\Models\students::where('status', 1)
        ->select('id', 'Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath')
        ->get();
    
    // Find missing ones
    $missing = [];
    foreach ($members as $student) {
        if (!empty($student->UserId) && !isset($existingCards[$student->UserId])) {
            $missing[] = $student;
        }
    }
    
    $totalMissing = count($missing);
    
    // Get batch to process
    $toProcess = array_slice($missing, $startFrom, $batchSize);
    
    if (empty($toProcess)) {
        return response()->json([
            'success' => true,
            'completed' => true,
            'total_members' => $members->count(),
            'existing_cards' => count($existingCards),
            'total_missing' => $totalMissing,
            'message' => 'All ID cards have been generated!'
        ]);
    }
    
    $generated = 0;
    $failed = 0;
    $errors = [];
    
    $path = 'bulk_generated_' . date('Ymd');
    $fullPath = public_path('idcard/' . $path);
    
    if (!file_exists($fullPath)) {
        mkdir($fullPath, 0755, true);
    }
    
    foreach ($toProcess as $student) {
        try {
            $snappy = \App::make('snappy.image');
            $html = view('Admin.id-card.generator', compact('student'))->render();
            $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
            $nameImage = $idCardName . '.jpg';
            
            $snappy->generateFromHtml($html, $fullPath . '/' . $nameImage, [
                'width' => 1,
            ]);
            
            $generated++;
            
        } catch (\Exception $e) {
            $failed++;
            $errors[] = "{$student->UserId}: " . substr($e->getMessage(), 0, 50);
        }
    }
    
    return response()->json([
        'success' => true,
        'completed' => false,
        'total_members' => $members->count(),
        'existing_cards' => count($existingCards),
        'total_missing' => $totalMissing,
        'batch_start' => $startFrom,
        'batch_size' => $batchSize,
        'next_start' => $startFrom + $batchSize,
        'processed' => count($toProcess),
        'generated' => $generated,
        'failed' => $failed,
        'errors' => $errors,
        'remaining' => $totalMissing - $startFrom - count($toProcess),
        'message' => "Generated {$generated}/{$batchSize}. Next: ?start=" . ($startFrom + $batchSize)
    ]);
});

Route::get('/scan-missing-idcards', function(\Illuminate\Http\Request $request) {
    $idCardDir = public_path('idcard');
    
    // Get all active members
    $members = \App\Models\students::where('status', 1)
        ->select('id', 'UserId')
        ->get();
    
    // Get all existing ID card folders
    $allFolders = [];
    if (\Illuminate\Support\Facades\File::isDirectory($idCardDir)) {
        $allFolders = \Illuminate\Support\Facades\File::directories($idCardDir);
    }
    
    // Build index of existing cards
    $existingCards = [];
    foreach ($allFolders as $folder) {
        $files = \Illuminate\Support\Facades\File::files($folder);
        foreach ($files as $file) {
            $basename = pathinfo($file, PATHINFO_FILENAME);
            $existingCards[$basename] = basename($folder);
        }
    }
    
    // Find missing
    $missing = [];
    $found = [];
    foreach ($members as $student) {
        if (!empty($student->UserId)) {
            if (isset($existingCards[$student->UserId])) {
                $found[] = $student->UserId;
            } else {
                $missing[] = $student->UserId;
            }
        }
    }
    
    return response()->json([
        'total_members' => $members->count(),
        'total_folders' => count($allFolders),
        'existing_card_files' => count($existingCards),
        'members_with_cards' => count($found),
        'members_missing_cards' => count($missing),
        'missing_user_ids' => array_slice($missing, 0, 100), // Show first 100
    ]);
});

// Migration route for teacher fields
Route::get('/migrate-teacher-fields-2026', function () {
    $tableName = 'event_registrations';
    
    if (\Illuminate\Support\Facades\Schema::hasColumn($tableName, 'teacher_count')) {
        return "Column 'teacher_count' already exists!";
    }
    
    \Illuminate\Support\Facades\Schema::table($tableName, function ($table) {
        $table->integer('teacher_count')->default(0)->after('guest_count');
        $table->string('teacher_phone', 20)->nullable()->after('teacher_count');
    });
    
    return "Teacher fields added successfully!";
});
