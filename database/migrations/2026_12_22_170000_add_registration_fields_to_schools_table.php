<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table): void {
            $table->string('status')->default('approved')->after('is_active');
            $table->timestamp('email_verified_at')->nullable()->after('status');
            $table->timestamp('approved_at')->nullable()->after('email_verified_at');
            $table->text('rejected_reason')->nullable()->after('approved_at');
            $table->unsignedSmallInteger('max_participants')->default(50)->after('rejected_reason');
            $table->boolean('registration_locked')->default(false)->after('max_participants');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table): void {
            $table->dropColumn([
                'status',
                'email_verified_at',
                'approved_at',
                'rejected_reason',
                'max_participants',
                'registration_locked',
            ]);
        });
    }
};
