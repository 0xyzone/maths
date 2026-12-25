<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_types', function (Blueprint $table): void {
            $table->dropForeign(['event_id']);
            $table->foreignId('event_id')->nullable()->change();
            $table->foreign('event_id')->references('id')->on('events')->nullOnDelete();
        });

        Schema::create('event_ticket_type', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('ticket_type_id')->constrained('ticket_types')->cascadeOnDelete();
            $table->decimal('price', 10, 2)->nullable();
            $table->unsignedInteger('quantity_limit')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'ticket_type_id']);
        });

        $now = now();
        $existing = DB::table('ticket_types')->whereNotNull('event_id')->get(['id', 'event_id']);
        foreach ($existing as $row) {
            DB::table('event_ticket_type')->insertOrIgnore([
                'event_id' => $row->event_id,
                'ticket_type_id' => $row->id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('event_ticket_type');

        Schema::table('ticket_types', function (Blueprint $table): void {
            $table->dropForeign(['event_id']);
            $table->foreignId('event_id')->nullable(false)->change();
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();
        });
    }
};
