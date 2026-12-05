@extends('gudang.layout')

@section('content')
@php
  $barangPayload = $barang->map(fn ($b) => [
    'id' => $b->id,
    'nama' => $b->nama_barang,
    'ukuran' => $b->ukuran ?: 'N/A',
    'lokasi' => $b->lokasi ?: '-',
    'kode_qr' => $b->kode_qr,
    'kategori' => $b->kategori->nama_kategori ?? '-',
    'baik' => (int) $b->stok_baik,
    'maks' => (int) $b->stok_baik,
  ])->values();

  $initialItems = old('items', []);
@endphp

<div class="card">
  <h2>Acara baru — barang keluar</h2>
  <p class="hint">Isi nama acara, lalu cari dan ketuk barang dari daftar untuk langsung menambahkannya. Atur jumlah tiap barang, lalu Simpan.</p>

  <form method="POST" action="/acara" id="form">
    @csrf
    <label for="nama_acara">Nama acara</label>
    <input id="nama_acara" name="nama_acara" value="{{ old('nama_acara') }}" placeholder="mis. Musrenbang" required>

    <label for="penanggung_jawab">Penanggung jawab</label>
    <input id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab') }}" placeholder="nama (opsional)">

    <label for="tanggal">Tanggal</label>
    <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', now()->toDateString()) }}" min="{{ now()->toDateString() }}">
    <p class="hint">Tidak bisa memilih tanggal sebelum hari ini.</p>

    @include('gudang.partials.acara_barang_picker', [
      'barangPayload' => $barangPayload,
      'initialItems' => $initialItems,
      'label' => 'Cari & tambah barang yang dibawa',
    ])

    <button type="submit">Simpan — barang keluar</button>
  </form>
</div>
@endsection
