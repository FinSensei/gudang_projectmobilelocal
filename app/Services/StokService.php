<?php

namespace App\Services;

use App\Models\DetailAcara;

class StokService
{
    /**
     * Jumlah barang yang masih terikat reservasi (acara status 'reservasi').
     * Acara berstatus 'aktif' tidak dihitung di sini karena jumlah_keluar-nya
     * sudah dikurangkan dari stok_baik saat konfirmasi (CheckoutService::konfirmasi),
     * sehingga hanya reservasi yang belum dikonfirmasi yang perlu dicadangkan.
     */
    public function jumlahDipesan(int $barangId): int
    {
        return (int) DetailAcara::where('barang_id', $barangId)
            ->whereHas('acara', fn ($q) => $q->where('status', 'reservasi'))
            ->sum('jumlah_keluar');
    }
}