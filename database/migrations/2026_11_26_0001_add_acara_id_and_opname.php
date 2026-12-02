<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('detail_pengembalian', function (Blueprint $t) {
            $t->foreignId('acara_id')->nullable()->after('barang_id')
                ->constrained('acara')->nullOnDelete();
        });

        Schema::create('opname', function (Blueprint $t) {
            $t->id();
            $t->date('tanggal');
            $t->string('dicatat_oleh')->default('operator');
            $t->text('catatan')->nullable();
            $t->timestamps();
        });

        Schema::create('opname_detail', function (Blueprint $t) {
            $t->id();
            $t->foreignId('opname_id')->constrained('opname')->cascadeOnDelete();
            $t->foreignId('barang_id')->constrained('barang')->cascadeOnDelete();
            $t->integer('stok_sistem');
            $t->integer('stok_fisik');
            $t->integer('selisih');
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('opname_detail');
        Schema::dropIfExists('opname');
        Schema::table('detail_pengembalian', function (Blueprint $t) {
            $t->dropConstrainedForeignId('acara_id');
        });
    }
};
