<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan role dan nomor telepon pelanggan tanpa menghapus data lama.
     * Kolom is_admin lama dipertahankan agar akun dan kode yang sudah berjalan
     * tetap kompatibel selama masa transisi ke role.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone', 30)->nullable()->after('email');
            });
        }

        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('customer')->index()->after('is_admin');
            });
        }

        // Akun lama: admin yang sudah ada tetap admin, akun lain menjadi pelanggan.
        DB::table('users')->where('is_admin', true)->update(['role' => 'admin']);
        DB::table('users')
            ->where(function ($query) {
                $query->where('is_admin', false)->orWhereNull('is_admin');
            })
            ->update(['role' => 'customer']);

        if (! Schema::hasColumn('reservations', 'user_id')) {
            Schema::table('reservations', function (Blueprint $table) {
                // Nullable agar reservasi lama yang dibuat sebelum login pelanggan
                // tetap tersimpan dan tidak perlu diubah.
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('users')
                    ->nullOnDelete()
                    ->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reservations', 'user_id')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }

        $indexNames = collect(Schema::getIndexes('users'))->pluck('name')->all();
        if (in_array('users_role_index', $indexNames, true)) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex(['role']);
            });
        }

        $columns = array_values(array_filter(
            ['role', 'phone'],
            fn (string $column) => Schema::hasColumn('users', $column)
        ));

        if ($columns !== []) {
            Schema::table('users', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
