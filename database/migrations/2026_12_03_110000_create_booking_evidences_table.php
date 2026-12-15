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
        if (! Schema::hasTable('booking_evidences')) {
            Schema::create('booking_evidences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
                $table->foreignId('mitra_id')->constrained('users')->cascadeOnDelete();
                $table->string('before_photo_path')->nullable();
                $table->string('after_photo_path')->nullable();
                $table->timestamp('before_uploaded_at')->nullable();
                $table->timestamp('after_uploaded_at')->nullable();
                $table->text('work_notes')->nullable();
                $table->timestamps();

                $table->unique('booking_id');
            });
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'accepted_at')) {
                $table->timestamp('accepted_at')->nullable()->after('status');
            }
            if (! Schema::hasColumn('bookings', 'en_route_at')) {
                $table->timestamp('en_route_at')->nullable()->after('accepted_at');
            }
            if (! Schema::hasColumn('bookings', 'started_at')) {
                $table->timestamp('started_at')->nullable()->after('en_route_at');
            }
            if (! Schema::hasColumn('bookings', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('started_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_evidences');

        Schema::table('bookings', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('bookings', 'accepted_at') ? 'accepted_at' : null,
                Schema::hasColumn('bookings', 'en_route_at') ? 'en_route_at' : null,
                Schema::hasColumn('bookings', 'started_at') ? 'started_at' : null,
                Schema::hasColumn('bookings', 'completed_at') ? 'completed_at' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
