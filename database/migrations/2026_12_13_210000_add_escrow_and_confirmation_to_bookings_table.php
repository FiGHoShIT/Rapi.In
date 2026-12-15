<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add escrow workflow, customer confirmation, and dispute mediation columns to bookings.
     * Supports both SQLite (tests) and PostgreSQL (Neon.tech production).
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check');
        }

        Schema::table('bookings', function (Blueprint $table) use ($driver) {
            if ($driver === 'sqlite') {
                $table->string('status', 30)->default('menunggu_pembayaran')->change();
            } elseif ($driver === 'pgsql') {
                $table->string('status', 30)->default('menunggu_pembayaran')->change();
            } else {
                $table->string('status', 30)->default('menunggu_pembayaran')->change();
            }

            if (! Schema::hasColumn('bookings', 'escrow_status')) {
                $table->string('escrow_status', 20)->default('none')->after('status');
            }
            if (! Schema::hasColumn('bookings', 'mitra_finished_at')) {
                $table->timestamp('mitra_finished_at')->nullable()->after('started_at');
            }
            if (! Schema::hasColumn('bookings', 'customer_confirmed_at')) {
                $table->timestamp('customer_confirmed_at')->nullable()->after('mitra_finished_at');
            }
            if (! Schema::hasColumn('bookings', 'escrow_released_at')) {
                $table->timestamp('escrow_released_at')->nullable()->after('completed_at');
            }
            if (! Schema::hasColumn('bookings', 'disputed_at')) {
                $table->timestamp('disputed_at')->nullable()->after('escrow_released_at');
            }
            if (! Schema::hasColumn('bookings', 'dispute_reason')) {
                $table->text('dispute_reason')->nullable()->after('disputed_at');
            }
            if (! Schema::hasColumn('bookings', 'escrow_resolution_notes')) {
                $table->text('escrow_resolution_notes')->nullable()->after('dispute_reason');
            }
            if (! Schema::hasColumn('bookings', 'escrow_resolved_by')) {
                $table->foreignId('escrow_resolved_by')
                    ->nullable()
                    ->after('escrow_resolution_notes')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'escrow_resolved_by')) {
                $table->dropConstrainedForeignId('escrow_resolved_by');
            }
            foreach ([
                'escrow_status',
                'mitra_finished_at',
                'customer_confirmed_at',
                'escrow_released_at',
                'disputed_at',
                'dispute_reason',
                'escrow_resolution_notes',
            ] as $col) {
                if (Schema::hasColumn('bookings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
