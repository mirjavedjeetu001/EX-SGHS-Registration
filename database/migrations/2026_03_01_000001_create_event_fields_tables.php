<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_fields', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('event_id');
            $table->string('label', 255);
            $table->enum('type', ['text', 'number', 'email', 'textarea', 'select', 'radio', 'checkbox', 'file', 'date']);
            $table->json('options')->nullable()->comment('JSON array for select/radio/checkbox options');
            $table->string('placeholder', 255)->nullable();
            $table->boolean('is_required')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('event_id');
        });

        Schema::create('event_field_values', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_registration_id');
            $table->unsignedBigInteger('event_field_id');
            $table->text('value')->nullable();
            $table->timestamps();

            $table->index('event_registration_id');
            $table->index('event_field_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_field_values');
        Schema::dropIfExists('event_fields');
    }
};
