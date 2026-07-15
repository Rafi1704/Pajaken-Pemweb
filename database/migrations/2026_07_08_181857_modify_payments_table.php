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
        Schema::table('payments', function (Blueprint $table) {
            // Hapus kolom lama yang tidak sesuai
            $table->dropColumn('amount');
            $table->dropColumn('va_number');

            // Tambah kolom baru yang dibutuhkan
            $table->decimal('total_pajak', 15, 2)->default(0)->after('vehicle_id');
            $table->decimal('biaya_admin', 15, 2)->default(0)->after('total_pajak');
            $table->decimal('swdkllj', 15, 2)->default(0)->after('biaya_admin');
            $table->decimal('denda', 15, 2)->default(0)->after('swdkllj');
            $table->decimal('total_bayar', 15, 2)->default(0)->after('denda');

            // Ubah kolom status
            $table->string('status')->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Kembalikan kolom lama
            $table->decimal('amount', 15, 2);
            $table->string('va_number');

            // Hapus kolom baru
            $table->dropColumn(['total_pajak', 'biaya_admin', 'swdkllj', 'denda', 'total_bayar']);

            // Kembalikan tipe kolom status
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->change();
        });
    }
};
