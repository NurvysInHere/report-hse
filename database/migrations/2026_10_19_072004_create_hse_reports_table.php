<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hse_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('email');
            $table->boolean('record_email')->default(false);

            $table->enum('location_type', [
                'Head Office', 'Area', 'GM', 'PMO', 'Branch'
            ]);

            $table->string('activity_type');
            $table->string('sub_activity_type');
            $table->text('activity_name');
            $table->date('activity_date');
            $table->string('area')->nullable();
            $table->string('bod_1')->nullable();
            $table->string('branch')->nullable();
            $table->string('evidence_file', 500);
            $table->text('insight');

            $table->timestamps();

            $table->index(['user_id', 'activity_date']);
            $table->index(['location_type', 'area', 'branch']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hse_reports');
    }
};