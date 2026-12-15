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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mitra_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('service_package_id')->constrained('service_packages');
            $table->integer('room_count')->default(1);
            $table->integer('area_sqm')->default(20);
            $table->json('addon_ids')->nullable();
            $table->date('scheduled_date');
            $table->string('scheduled_time', 10);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->text('address');
            $table->text('address_notes');
            $table->integer('total_price');
            $table->enum('status', [
                'menunggu_pembayaran',
                'mencari_mitra',
                'diterima',
                'dalam_perjalanan',
                'dikerjakan',
                'selesai',
                'dibatalkan',
            ])->default('menunggu_pembayaran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
