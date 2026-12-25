<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table): void {
            $table->string('fee_type', 20)->default('bulk')->after('exhibitor_fee');
        });

        Schema::table('event_payments', function (Blueprint $table): void {
            $table->unsignedInteger('student_count')->nullable()->after('amount');
            $table->json('selected_student_ids')->nullable()->after('student_count');
        });
    }

    public function down(): void
    {
        Schema::table('event_payments', function (Blueprint $table): void {
            $table->dropColumn(['student_count', 'selected_student_ids']);
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->dropColumn('fee_type');
        });
    }
};
