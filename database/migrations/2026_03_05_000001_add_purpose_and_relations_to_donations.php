<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            if (!Schema::hasColumn('donations', 'purpose')) {
                $table->string('purpose')->nullable()->after('category');
            }
            if (!Schema::hasColumn('donations', 'student_id')) {
                $table->unsignedBigInteger('student_id')->nullable()->after('remarks');
            }
            if (!Schema::hasColumn('donations', 'donated_by')) {
                $table->unsignedBigInteger('donated_by')->nullable()->after('student_id'); // Admin who made donation on behalf
            }
            if (!Schema::hasColumn('donations', 'donated_for_batch')) {
                $table->string('donated_for_batch')->nullable()->after('donated_by'); // If donation is for a batch
            }
            if (!Schema::hasColumn('donations', 'donated_for_student_id')) {
                $table->unsignedBigInteger('donated_for_student_id')->nullable()->after('donated_for_batch'); // If donation for specific student
            }
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn(['purpose', 'student_id', 'donated_by', 'donated_for_batch', 'donated_for_student_id']);
        });
    }
};
