<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('type', 30); // bank_transfer, qr_wallet, cash, other
            $table->boolean('is_active')->default(true);
            $table->string('bank_name')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('branch')->nullable();
            $table->string('swift_code', 50)->nullable();
            $table->string('wallet_provider')->nullable();
            $table->string('wallet_id')->nullable();
            $table->string('cash_location')->nullable();
            $table->string('contact_person')->nullable();
            $table->text('details')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->text('instructions')->nullable();
            $table->timestamps();
        });

        Schema::create('event_payment_method', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_method_id')->constrained('payment_methods')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['event_id', 'payment_method_id']);
        });

        Schema::table('event_payments', function (Blueprint $table): void {
            $table->foreignId('payment_method_id')
                ->nullable()
                ->after('school_id')
                ->constrained('payment_methods')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('event_payments', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('payment_method_id');
        });

        Schema::dropIfExists('event_payment_method');
        Schema::dropIfExists('payment_methods');
    }
};
