@extends('gudang.layout')

@section('content')
@php
  $awalMap = $acara->detailAcara
    ->pluck('jumlah_keluar', 'barang_id')
    ->map(fn ($v) => (int) $v);

  $isAktif = $acara->status === 'aktif';

  $barangPayload = $barang->map(function ($b) use ($awalMap, $isAktif) {
    $awal = $awalMap[$b->id] ?? 0;
    $baik = (int) $b->stok_baik;
    return [
      'id' => $b->id,
      'nama' => $b->nama_barang,
      'ukuran' => $b->ukuran ?: 'N/A',
      'lokasi' => $b->lokasi ?: '-',
      'kode_qr' => $b->kode_qr,
      'kategori' => $b->kategori->nama_kategori ?? '-',
      'baik' => $baik,
      'maks' => $isAktif ? ($baik + $awal) : $baik,
    ];
  })->values();

  $initialItems = session()->hasOldInput()
    ? old('items', [])
    : $acara->detailAcara->map(fn ($d) => [
        'barang_id' => $d->barang_id,
        'jumlah' => (int) $d->jumlah_keluar,
      ])->values();
@endphp

<div class="card">
  <h2>Edit acara</h2>
  <p class="hint">
    @if($acara->status === 'aktif')
      Barang sudah keluar dari gudang. <b>Tambah</b> barang → stok baik berkurang.
      <b>Kurangi / hapus</b> → stok baik bertambah.
    @else
      Status <b>reservasi</b> — stok belum dipotong. Perubahan di sini hanya mengubah daftar pesanan.
    @endif
  </p>

  <form method="POST" action="/acara/{{ $acara->id }}" id="form-edit-acara">
    @csrf
    @method('PUT')

    <label for="nama_acara">Nama acara</label>
    <input id="nama_acara" name="nama_acara" value="{{ old('nama_acara', $acara->nama_acara) }}" required>

    <label for="tanggal">Tanggal</label>
    <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', $acara->tanggal?->format('Y-m-d')) }}">

    <label for="penanggung_jawab">Penanggung jawab</label>
    <input id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab', $acara->penanggung_jawab) }}">

    @include('gudang.partials.acara_barang_picker', [
      'barangPayload' => $barangPayload,
      'initialItems' => $initialItems,
      'label' => 'Barang yang dibawa',
    ])

    <button type="submit" style="margin-top:14px">Simpan perubahan</button>
    <a href="/proses" class="back">Batal</a>
  </form>
</div>
@endsection
