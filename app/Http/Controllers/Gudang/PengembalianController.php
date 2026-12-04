<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\DetailPengembalian;
use App\Models\LogAktivitas;
use App\Models\Pengembalian;
use App\Services\PengembalianService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PengembalianController extends Controller
{
    public function form()
    {
        $aktif = Acara::where('status', 'aktif')->with('detailAcara.barang')->orderByDesc('id')->get();

        return view('gudang.pengembalian', compact('aktif'));
    }

    /** Ringkasan hitungan pengembalian — dipakai preview & simpan. */
    private function ringkas(array $data): array
    {
        $detailAcara = DetailAcara::with('barang')->whereIn('acara_id', $data['acara_ids'])->get();
        $outMap = [];
        $barangMap = [];
        foreach ($detailAcara as $d) {
            $outMap[$d->barang_id] = ($outMap[$d->barang_id] ?? 0) + (int) $d->jumlah_keluar;
            if ($d->barang) {
                $barangMap[$d->barang_id] = $d->barang;
            }
        }

        $allowedAcaraIds = array_map('intval', $data['acara_ids']);
        $ringanMap = $this->agregat($data, 'rusak_ringan', $allowedAcaraIds);
        $beratMap  = $this->agregat($data, 'rusak_berat', $allowedAcaraIds);
        $hilangMap = $this->agregat($data, 'hilang', $allowedAcaraIds);
        $ketMap    = $this->agregatKet($data, 'keterangan', $allowedAcaraIds);

        // Validasi per (acara_id, barang_id) jika form mengirim kunci "acara_id-barang_id"
        $lebihPerAcara = [];
        $rawInputs = [];
        $sisaLegacy = [];
        foreach ($detailAcara as $d) {
            $aid = (int) $d->acara_id;
            $bid = (int) $d->barang_id;
            $out = (int) $d->jumlah_keluar;
            $key = $aid.'-'.$bid;

            $hasPerAcara = array_key_exists($key, $data['rusak_ringan'] ?? [])
                || array_key_exists($key, $data['rusak_berat'] ?? [])
                || array_key_exists($key, $data['hilang'] ?? []);

            if ($hasPerAcara) {
                $r = (int) ($data['rusak_ringan'][$key] ?? 0);
                $b = (int) ($data['rusak_berat'][$key] ?? 0);
                $h = (int) ($data['hilang'][$key] ?? 0);
                $k = trim((string) ($data['keterangan'][$key] ?? ''));
                if ($r + $b + $h > $out) {
                    $nama = $d->barang?->nama_barang ?? ('Barang #'.$bid);
                    $lebihPerAcara[] = "{$nama} (isi ".($r + $b + $h).", keluar {$out})";
                }
            } else {
                // Fallback untuk payload lama berbasis barang_id: distribusikan tanpa duplikasi
                if (! isset($sisaLegacy[$bid])) {
                    $sisaLegacy[$bid] = [
                        'r' => (int) ($ringanMap[$bid] ?? 0),
                        'b' => (int) ($beratMap[$bid] ?? 0),
                        'h' => (int) ($hilangMap[$bid] ?? 0),
                    ];
                }
                $kapasitas = $out;
                $r = min($kapasitas, $sisaLegacy[$bid]['r']);
                $sisaLegacy[$bid]['r'] -= $r;
                $kapasitas -= $r;

                $b = min($kapasitas, $sisaLegacy[$bid]['b']);
                $sisaLegacy[$bid]['b'] -= $b;
                $kapasitas -= $b;

                $h = min($kapasitas, $sisaLegacy[$bid]['h']);
                $sisaLegacy[$bid]['h'] -= $h;

                $k = trim((string) ($ketMap[$bid] ?? ''));
            }

            $rawInputs[] = [
                'key' => $key,
                'acara_id' => $aid,
                'barang_id' => $bid,
                'keluar' => $out,
                'kembali' => max(0, $out - $r - $b - $h),
                'ringan' => $r,
                'berat' => $b,
                'hilang' => $h,
                'keterangan' => $k !== '' ? $k : null,
            ];
        }

        if ($lebihPerAcara) {
            return ['error' => 'Ringan + berat + hilang melebihi jumlah keluar: '.implode(', ', $lebihPerAcara)];
        }

        // Ringan + berat + hilang total per barang juga tidak boleh melebihi jumlah keluar
        $lebih = [];
        foreach ($outMap as $bid => $out) {
            $total = ($ringanMap[$bid] ?? 0) + ($beratMap[$bid] ?? 0) + ($hilangMap[$bid] ?? 0);
            if ($total > $out) {
                $nama = $barangMap[$bid]?->nama_barang ?? ('Barang #'.$bid);
                $lebih[] = "{$nama} (isi {$total}, keluar {$out})";
            }
        }
        if ($lebih) {
            return ['error' => 'Ringan + berat + hilang melebihi jumlah keluar: '.implode(', ', $lebih)];
        }

        $rows = [];
        foreach ($outMap as $bid => $out) {
            $b = $barangMap[$bid] ?? null;
            $ringan = (int) ($ringanMap[$bid] ?? 0);
            $berat  = (int) ($beratMap[$bid] ?? 0);
            $hilang = (int) ($hilangMap[$bid] ?? 0);

            // Baik dihitung otomatis = keluar - ringan - berat - hilang
            $baik = max(0, $out - $ringan - $berat - $hilang);

            $rows[] = [
                'barang_id' => $bid,
                'nama' => $b?->nama_barang ?? ('Barang #'.$bid),
                'keluar' => $out,
                'kembali' => $baik,
                'ringan' => $ringan,
                'berat' => $berat,
                'hilang' => $hilang,
                'keterangan' => $ketMap[$bid] ?? null,
            ];
        }

        return ['rows' => $rows, 'rawInputs' => $rawInputs, 'outMap' => $outMap];
    }

    /** Jumlahkan satu field per barang_id; terima kunci "barang_id" maupun "acara_id-barang_id". */
    private function agregat(array $data, string $field, array $allowedAcaraIds = []): array
    {
        $out = [];
        foreach (($data[$field] ?? []) as $key => $val) {
            $key = (string) $key;
            $pos = strrpos($key, '-');
            if ($pos !== false) {
                $aid = (int) substr($key, 0, $pos);
                if ($allowedAcaraIds && ! in_array($aid, $allowedAcaraIds, true)) {
                    continue;
                }
                $bid = (int) substr($key, $pos + 1);
            } else {
                $bid = (int) $key;
            }
            $out[$bid] = ($out[$bid] ?? 0) + (int) $val;
        }
        return $out;
    }

    /** Keterangan per barang_id (nilai tidak kosong, kunci terakhir menang). */
    private function agregatKet(array $data, string $field, array $allowedAcaraIds = []): array
    {
        $out = [];
        foreach (($data[$field] ?? []) as $key => $val) {
            $key = (string) $key;
            $pos = strrpos($key, '-');
            if ($pos !== false) {
                $aid = (int) substr($key, 0, $pos);
                if ($allowedAcaraIds && ! in_array($aid, $allowedAcaraIds, true)) {
                    continue;
                }
                $bid = (int) substr($key, $pos + 1);
            } else {
                $bid = (int) $key;
            }
            $val = trim((string) $val);
            if ($val !== '') {
                $out[$bid] = $val;
            }
        }
        return $out;
    }

    /** Aturan validasi bersama preview & simpan. */
    private function aturan(): array
    {
        return [
            'acara_ids' => 'required|array|min:1',
            'acara_ids.*' => 'exists:acara,id,deleted_at,NULL',
            'kembali' => 'nullable|array',   // baik dihitung otomatis
            'kembali.*' => 'nullable|integer|min:0',
            'rusak_ringan' => 'nullable|array',
            'rusak_ringan.*' => 'nullable|integer|min:0',
            'rusak_berat' => 'nullable|array',
            'rusak_berat.*' => 'nullable|integer|min:0',
            'hilang' => 'nullable|array',
            'hilang.*' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|array',
            'keterangan.*' => 'nullable|string|max:255',
        ];
    }

    // preview (langkah 1): hitung dulu, belum simpan
    public function preview(Request $request)
    {
        $validator = Validator::make($request->all(), $this->aturan());
        if ($validator->fails()) {
            return redirect('/pengembalian')->withErrors($validator)->withInput();
        }
        $data = $validator->validated();

        // Acara yang sudah selesai tidak boleh diproses ulang
        $selesai = Acara::whereIn('id', $data['acara_ids'])->where('status', '!=', 'aktif')->exists();
        if ($selesai) {
            return redirect('/pengembalian')->withErrors(['acara_ids' => 'Ada acara yang sudah selesai. Pilih hanya acara yang masih aktif.'])->withInput();
        }

        $ringkas = $this->ringkas($data);
        if (isset($ringkas['error'])) {
            return redirect('/pengembalian')->withErrors(['rusak_ringan' => $ringkas['error']])->withInput();
        }

        $rows = $ringkas['rows'];
        $rawInputs = $ringkas['rawInputs'];
        $totalHilang = array_sum(array_column($rows, 'hilang'));

        return view('gudang.pengembalian_review', [
            'acara_ids' => $data['acara_ids'],
            'rows' => $rows,
            'rawInputs' => $rawInputs,
            'totalHilang' => $totalHilang,
            'tanggal' => $request->input('tanggal') ?: now()->toDateString(),
        ]);
    }

    // simpan (langkah 2): panggil service
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->aturan() + ['tanggal' => 'nullable|date']);
        if ($validator->fails()) {
            return redirect('/pengembalian')->withErrors($validator)->withInput();
        }
        $data = $validator->validated();

        // Acara yang sudah selesai tidak boleh diproses ulang
        $selesai = Acara::whereIn('id', $data['acara_ids'])->where('status', '!=', 'aktif')->exists();
        if ($selesai) {
            return redirect('/pengembalian')->withErrors(['acara_ids' => 'Ada acara yang sudah selesai. Pilih hanya acara yang masih aktif.'])->withInput();
        }

        // Ringan + berat + hilang tidak boleh melebihi jumlah keluar
        $ringkas = $this->ringkas($data);
        if (isset($ringkas['error'])) {
            return redirect('/pengembalian')->withErrors(['rusak_ringan' => $ringkas['error']])->withInput();
        }

        $penyesuaian = [];
        $rawInputs = $ringkas['rawInputs'];

        try {
            DB::transaction(function () use ($data, $rawInputs, &$penyesuaian) {
                // Kunci baris acara: dua operator tidak bisa memproses acara yang sama
                $terkunci = Acara::whereIn('id', $data['acara_ids'])->lockForUpdate()->get();

                if ($terkunci->count() !== count($data['acara_ids'])) {
                    throw new \RuntimeException('Ada acara yang tidak ditemukan.');
                }
                if ($terkunci->contains(fn ($a) => $a->status !== 'aktif')) {
                    throw new \RuntimeException('Ada acara yang sudah selesai. Pilih hanya acara yang masih aktif.');
                }

                $p = Pengembalian::create([
                    'tanggal_pulang' => $data['tanggal'] ?? now()->toDateString(),
                    'dicatat_oleh' => auth()->user()?->name ?? 'operator',
                ]);
                $p->acara()->attach($data['acara_ids']);

                // Kunci baris barang (cegah lost update antar-operator)
                foreach (collect($rawInputs)->pluck('barang_id')->unique() as $bid) {
                    Barang::whereKey($bid)->lockForUpdate()->first();
                }

                // Satu baris detail per (acara, barang) -> kehilangan terlacak per acara tanpa duplikasi
                foreach ($rawInputs as $item) {
                    DetailPengembalian::create([
                        'pengembalian_id' => $p->id,
                        'barang_id' => $item['barang_id'],
                        'acara_id' => $item['acara_id'],
                        'jumlah_kembali' => $item['kembali'],
                        'jumlah_rusak_ringan' => $item['ringan'],
                        'jumlah_rusak_berat' => $item['berat'],
                        'jumlah_hilang' => $item['hilang'],
                        'keterangan' => $item['keterangan'],
                    ]);
                }

                $penyesuaian = app(PengembalianService::class)->hitung($p);
                LogAktivitas::create(['aksi' => 'pengembalian', 'entitas' => 'pengembalian', 'keterangan' => 'batch #'.$p->id]);
            });
        } catch (\RuntimeException $e) {
            return redirect('/pengembalian')->withErrors(['acara_ids' => $e->getMessage()])->withInput();
        }

        // Tampilkan peringatan di layar kalau ada input yang disesuaikan otomatis
        $pesanOk = 'Pengembalian disimpan, stok diperbarui.';
        if (! empty($penyesuaian)) {
            $daftar = [];
            foreach ($penyesuaian as $pen) {
                $daftar[] = "{$pen['nama_barang']}: Anda isi kembali {$pen['input_kembali']}, tapi yang keluar cuma {$pen['qty_out']}. Kami ubah jadi {$pen['dijadikan']}.";
            }
            $pesanOk .= ' Perhatian: '.implode(' ', $daftar);
        }

        return redirect('/')->with('ok', $pesanOk);
    }

    /** Undo pengembalian: kembalikan stok & status acara ke aktif */
    public function undo($id)
    {
        $batchId = (int) $id;

        $status = DB::transaction(function () use ($batchId) {
            $p = Pengembalian::withTrashed()
                ->whereKey($batchId)
                ->lockForUpdate()
                ->with(['acara', 'detailPengembalian'])
                ->firstOrFail();

            if ($p->trashed()) {
                return 'already_trashed';
            }

            $acaraIds = $p->acara->pluck('id')->all();

            // Guard: acara yang sudah 'batal' tidak boleh di-undo — stoknya sudah
            // dikembalikan oleh batalkan(), sehingga undo akan memotong stok dobel.
            // Acara 'selesai' tetap boleh di-undo (alur normal: kembali lalu undo).
            if ($p->acara->contains(fn ($a) => $a->status === 'batal')) {
                return 'acara_batal';
            }

            foreach ($p->detailPengembalian as $detail) {
                $b = Barang::whereKey($detail->barang_id)->lockForUpdate()->first();
                if ($b) {
                    // Batalkan efek: barang yang tadinya masuk harus dikeluarkan lagi
                    // CATATAN: aturan reversal baik/ringan/berat/hilang di sini WAJIB
                    // sinkron dengan AcaraController::batalkan() dan
                    // PengembalianService::hitung(). Ubah ketiganya bila salah satu berubah.
                    $b->stok_baik = max(0, (int) $b->stok_baik - (int) $detail->jumlah_kembali);
                    $b->stok_rusak_ringan = max(0, (int) $b->stok_rusak_ringan - (int) $detail->jumlah_rusak_ringan);
                    $b->stok_rusak_berat = max(0, (int) $b->stok_rusak_berat - (int) $detail->jumlah_rusak_berat);
                    // barang hilang kembali dianggap ada
                    $b->stok_total += (int) $detail->jumlah_hilang;
                    $b->save();
                }
            }

            Acara::whereIn('id', $acaraIds)
                ->where('status', '!=', 'batal')
                ->update(['status' => 'aktif']);
            $p->delete(); // soft delete
            LogAktivitas::create(['aksi' => 'undo_pengembalian', 'entitas' => 'pengembalian', 'keterangan' => 'batch #'.$p->id]);

            return 'ok';
        });

        if ($status === 'already_trashed') {
            return back()->with('err', 'Pengembalian ini sudah dibatalkan.');
        }

        if ($status === 'acara_batal') {
            return back()->with('err', 'Acara sudah dibatalkan/selesai. Pengembalian tidak bisa di-undo.');
        }

        return back()->with('ok', "Pengembalian batch #{$batchId} dibatalkan, stok dikembalikan.");
    }
}
