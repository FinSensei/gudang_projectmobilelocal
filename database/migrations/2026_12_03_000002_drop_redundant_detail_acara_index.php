<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Membersihkan index yang menjadi redundan setelah integritas DB ditambahkan.
 *
 * `detail_acara_acara_barang_index` (non-unik, dari 2026_11_25_0001_index_performa)
 * mencakup kolom yang sama persis dengan `detail_acara_acara_barang_unique`
 * (dari 2026_12_03_000001). Index unik adalah superset dari index non-unik untuk
 * enforcement maupun performa lookup, jadi yang non-unik tidak lagi diperlukan.
 *
 * Migrasi ini terpisah karena 2026_12_03_000001 sudah pernah dijalankan; dengan
 * begitu database yang sudah termigrasi tetap mendapat pembersihan tanpa rollback.
 */
class DropRedundantDetailAcaraIndex extends Migration
{
    public function up(): void
    {
        try {
            Schema::table('detail_acara', function (Blueprint $table) {
                $table->dropIndex('detail_acara_acara_barang_index');
            });
        } catch (\Throwable $e) {
            // Aman: index bisa saja sudah tidak ada.
            Log::warning('Gagal drop index redundan detail_acara_acara_barang_index: ' . $e->getMessage());
        }
    }

    public function down(): void
    {
        try {
            Schema::table('detail_acara', function (Blueprint $table) {
                $table->index(['acara_id', 'barang_id'], 'detail_acara_acara_barang_index');
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal memulihkan detail_acara_acara_barang_index: ' . $e->getMessage());
        }
    }
}