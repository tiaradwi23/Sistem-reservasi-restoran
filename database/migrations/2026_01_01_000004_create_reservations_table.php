<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('customer_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->date('reservation_date');
            $table->time('reservation_time');
            $table->unsignedSmallInteger('guest_count');
            $table->string('area', 30);
            $table->unsignedSmallInteger('table_capacity');
            $table->text('notes')->nullable();
            $table->string('status', 40)->default('menunggu_verifikasi')->index();
            $table->timestamps();
            $table->index(['area','reservation_date','reservation_time','status'], 'reservations_conflict_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('reservations'); }
};
