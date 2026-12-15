<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('booking_evidences', function (Blueprint $table) {
            if (! Schema::hasColumn('booking_evidences', 'audit_status')) {
                $table->string('audit_status', 30)->default('pending_audit')->after('work_notes');
            }
            if (! Schema::hasColumn('booking_evidences', 'admin_audit_notes')) {
                $table->text('admin_audit_notes')->nullable()->after('audit_status');
            }
            if (! Schema::hasColumn('booking_evidences', 'audited_at')) {
                $table->timestamp('audited_at')->nullable()->after('admin_audit_notes');
            }
            if (! Schema::hasColumn('booking_evidences', 'audited_by')) {
                $table->foreignId('audited_by')->nullable()->after('audited_at')->constrained('users')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_evidences', function (Blueprint $table) {
            if (Schema::hasColumn('booking_evidences', 'audited_by')) {
                $table->dropConstrainedForeignId('audited_by');
            }
            $columns = array_values(array_filter([
                Schema::hasColumn('booking_evidences', 'audit_status') ? 'audit_status' : null,
                Schema::hasColumn('booking_evidences', 'admin_audit_notes') ? 'admin_audit_notes' : null,
                Schema::hasColumn('booking_evidences', 'audited_at') ? 'audited_at' : null,
            ]));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
