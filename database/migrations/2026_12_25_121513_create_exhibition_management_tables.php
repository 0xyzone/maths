<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('theme')->nullable();
            $table->text('description')->nullable();
            $table->string('venue')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->dateTime('registration_deadline')->nullable();
            $table->decimal('exhibitor_fee', 10, 2)->default(0);
            $table->string('currency', 10)->default('NPR');
            $table->unsignedInteger('max_exhibitors')->nullable();
            $table->string('status', 30)->default('draft');
            $table->timestamps();
        });

        Schema::create('event_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('currency', 10)->default('NPR');
            $table->string('payment_method', 30); // bank_transfer, qr_wallet, cash, waived
            $table->string('reference_number')->nullable();
            $table->string('receipt_path')->nullable();
            $table->date('paid_at')->nullable();
            $table->string('status', 20)->default('pending'); // pending, verified, rejected
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('event_exhibitors', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_payment_id')->nullable()->constrained('event_payments')->nullOnDelete();
            $table->boolean('is_complimentary')->default(false);
            $table->string('booth_number', 50)->nullable();
            $table->string('zone', 100)->nullable();
            $table->string('exhibit_title')->nullable();
            $table->string('category', 100)->nullable();
            $table->text('abstract')->nullable();
            $table->text('equipment_notes')->nullable();
            $table->string('check_in_status', 30)->default('registered');
            $table->timestamp('checked_in_at')->nullable();
            $table->foreignId('attached_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['event_id', 'school_id']);
        });

        Schema::create('event_exhibitor_participant', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_exhibitor_id')->constrained('event_exhibitors')->cascadeOnDelete();
            $table->foreignId('participant_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['event_exhibitor_id', 'participant_id'], 'exhibitor_participant_unique');
        });

        Schema::create('event_sessions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('session_type', 40)->default('demonstration');
            $table->string('speaker_name')->nullable();
            $table->string('zone_or_hall', 100)->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('event_staff', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('role', 40)->default('coordinator');
            $table->string('assigned_zone', 100)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_staff');
        Schema::dropIfExists('event_sessions');
        Schema::dropIfExists('event_exhibitor_participant');
        Schema::dropIfExists('event_exhibitors');
        Schema::dropIfExists('event_payments');
        Schema::dropIfExists('events');
    }
};
