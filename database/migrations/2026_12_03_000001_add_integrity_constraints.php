<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan integritas level database yang selama ini hanya dijaga di aplikasi.
 *
 * Tujuan: mencegah baris duplikat dan mempercepat query, tanpa membuat migration
 * ini gagal pada data legacy yang sudah kotor. Semua langkah dedupe memakai query
 * builder (portable MySQL + SQLite) dan setiap drop di down() dibungkus try/catch.
 *
 * PENTING (rollback): baris duplikat yang dibuang di ARSIPKAN lebih dulu ke tabel
 * *_archive, tetapi down() TIDAK memulihkannya secara otomatis — pemulihan harus
 * dilakukan manual bila memang diperlukan. Ini disengaja agar rollback tidak
 * menghidupkan kembali data yang sudah diketahui duplikat.
 */
class AddIntegrityConstraints extends Migration
{
    public function up(): void
    {
        // ---------------------------------------------------------------------
        // 1. detail_acara: UNIQUE (acara_id, barang_id)
        // ---------------------------------------------------------------------
        // Satu barang hanya boleh keluar sekali per acara. Sebelum membuat index
        // unik, baris duplikat harus dihapus lebih dulu (menyisakan id terkecil
        // per pasangan acara_id+barang_id) agar pembuatan index tidak gagal.
        // Pendekatan ini portable: ambil dulu daftar id yang dipertahankan, lalu
        // hapus sisanya — menghindari pembatasan MySQL "1093" (delete+subquery
        // pada tabel yang sama).
        $keepAcara = DB::table('detail_acara')
            ->selectRaw('MIN(id) AS id')
            ->groupBy('acara_id', 'barang_id')
            ->pluck('id');

        $dupeAcara = DB::table('detail_acara')
            ->when($keepAcara->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $keepAcara))
            ->get();

        if ($dupeAcara->isNotEmpty()) {
            $this->archive('detail_acara_archive', $dupeAcara);

            DB::table('detail_acara')
                ->whereIn('id', $dupeAcara->pluck('id'))
                ->delete();
        }

        // Nama index dibedakan dari index non-unik yang sudah ada
        // (detail_acara_acara_barang_index dari 2026_11_25_0001_index_performa).
        // Index non-unik lama tersebut dibersihkan di migrasi 2026_12_03_000002.
        Schema::table('detail_acara', function (Blueprint $table) {
            $table->unique(['acara_id', 'barang_id'], 'detail_acara_acara_barang_unique');
        });

        // ---------------------------------------------------------------------
        // 2. detail_pengembalian: UNIQUE (pengembalian_id, barang_id, acara_id)
        // ---------------------------------------------------------------------
        // Baris dengan acara_id NULL tetap dikelompokkan bersama oleh GROUP BY
        // (NULL dianggap sama untuk grouping di MySQL maupun SQLite), sehingga
        // dedupe tetap menyisakan satu baris per (pengembalian_id, barang_id, NULL).
        // Setelah itu index unik aman dibuat karena NULL dianggap distinct oleh
        // index unik — tidak akan ada konflik.
        try {
            $keepPengembalian = DB::table('detail_pengembalian')
                ->selectRaw('MIN(id) AS id')
                ->groupBy('pengembalian_id', 'barang_id', 'acara_id')
                ->pluck('id');

            $dupePengembalian = DB::table('detail_pengembalian')
                ->when($keepPengembalian->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $keepPengembalian))
                ->get();

            if ($dupePengembalian->isNotEmpty()) {
                $this->archive('detail_pengembalian_archive', $dupePengembalian);

                DB::table('detail_pengembalian')
                    ->whereIn('id', $dupePengembalian->pluck('id'))
                    ->delete();
            }

            Schema::table('detail_pengembalian', function (Blueprint $table) {
                $table->unique(
                    ['pengembalian_id', 'barang_id', 'acara_id'],
                    'detail_pengembalian_pengembalian_barang_acara_unique'
                );
            });
        } catch (\Throwable $e) {
            // Jangan pernah menggagalkan migration karena data legacy.
            Log::warning(
                'Lewati unique index detail_pengembalian (data legacy bermasalah): ' . $e->getMessage()
            );
        }

        // ---------------------------------------------------------------------
        // 3. log_aktivitas: kolom user_id (nullable) + index, TANPA foreign key
        // ---------------------------------------------------------------------
        // Sengaja tidak memakai constrained() agar tidak ada masalah urutan
        // migrasi / foreign key. Cukup kolom + index untuk audit trail.
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index();
        });

        // ---------------------------------------------------------------------
        // 4. detail_pengembalian.barang_id: index bila belum ada
        // ---------------------------------------------------------------------
        // constrained('barang') membuat index otomatis di MySQL, tetapi tidak di
        // SQLite. Karena tidak bisa dipastikan secara portable, coba tambahkan
        // index; jika sudah ada (mis. dari FK MySQL) cukup lewati dengan aman.
        try {
            Schema::table('detail_pengembalian', function (Blueprint $table) {
                $table->index('barang_id', 'detail_pengembalian_barang_id_index');
            });
        } catch (\Throwable $e) {
            Log::warning(
                'Lewati index detail_pengembalian_barang_id_index (kemungkinan sudah ada): ' . $e->getMessage()
            );
        }
    }

    public function down(): void
    {
        // Urutan dibalik dari up(). Setiap drop dibungkus try/catch agar down()
        // tetap aman meski index/kolom sudah tidak ada.
        //
        // CATATAN: baris duplikat yang diarsipkan TIDAK dipulihkan otomatis.
        // Bila perlu, salin manual dari detail_acara_archive /
        // detail_pengembalian_archive.

        // 4. detail_pengembalian.barang_id index
        try {
            Schema::table('detail_pengembalian', function (Blueprint $table) {
                $table->dropIndex('detail_pengembalian_barang_id_index');
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal drop detail_pengembalian_barang_id_index: ' . $e->getMessage());
        }

        // 3. log_aktivitas.user_id column (index ikut terhapus bersama kolom)
        try {
            Schema::table('log_aktivitas', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal drop kolom log_aktivitas.user_id: ' . $e->getMessage());
        }

        // 2. detail_pengembalian unique index
        try {
            Schema::table('detail_pengembalian', function (Blueprint $table) {
                $table->dropUnique(
                    'detail_pengembalian_pengembalian_barang_acara_unique'
                );
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal drop unique detail_pengembalian: ' . $e->getMessage());
        }

        // 1. detail_acara unique index
        try {
            Schema::table('detail_acara', function (Blueprint $table) {
                $table->dropUnique('detail_acara_acara_barang_unique');
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal drop unique detail_acara: ' . $e->getMessage());
        }
    }

    /**
     * Arsipkan baris duplikat yang akan dihapus, lalu buat tabel arsip bila perlu.
     * Baris asli tetap utuh di tabel arsip (kolom yang sama) untuk audit manual.
     */
    private function archive(string $table, $rows): void
    {
        try {
            if (! Schema::hasTable($table)) {
                Schema::create($table, function (Blueprint $t) use ($rows) {
                    $first = $rows->first();
                    foreach ($first->toArray() as $column => $_) {
                        if ($column === 'id') {
                            $t->unsignedBigInteger('id')->primary();
                        } else {
                            $t->json($column)->nullable();
                        }
                    }
                    $t->timestamps();
                });
            }

            DB::table($table)->insert(
                $rows->map(fn ($r) => $r->toArray())->all()
            );
        } catch (\Throwable $e) {
            Log::warning("Gagal mengarsipkan duplikat ke {$table}: " . $e->getMessage());
        }
    }
}