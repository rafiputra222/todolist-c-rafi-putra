<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom deadline dan status ke tabel tasks.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->date('deadline')->nullable()->after('description');
            $table->enum('status', ['Penting sekali', 'Menengah', 'Tidak harus'])->default('Menengah')->after('deadline');
        });
    }

    /**
     * Hapus kolom deadline dan status jika rollback.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['deadline', 'status']);
        });
    }
};
