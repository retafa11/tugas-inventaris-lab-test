@extends('layouts.app', ['title' => $mode === 'create' ? 'Tambah Barang' : 'Edit Barang'])

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $mode === 'create' ? 'Tambah Barang' : 'Edit Barang' }}</h1>
        <p>Semua data yang disimpan otomatis menjadi milik akun {{ auth()->user()->name }}.</p>
    </div>
    <a class="btn ghost" href="{{ route('barang.index') }}">Kembali</a>
</div>

<section class="card form-card">
    <form method="post" action="{{ $mode === 'create' ? route('barang.store') : route('barang.update', $barang) }}">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif
        <div class="form-grid">
            <div class="field">
                <label for="nama_barang">Nama Barang</label>
                <input id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" maxlength="100" required>
            </div>
            <div class="field">
                <label for="kode_barang">Kode Barang</label>
                <input id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" maxlength="50" required>
            </div>
            <div class="field">
                <label for="kategori">Kategori</label>
                <input id="kategori" name="kategori" value="{{ old('kategori', $barang->kategori) }}" maxlength="100" placeholder="Komputer, Jaringan, Multimedia" required>
            </div>
            <div class="field">
                <label for="jumlah">Jumlah</label>
                <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', $barang->jumlah) }}" required>
            </div>
            <div class="field">
                <label for="kondisi">Kondisi</label>
                <select id="kondisi" name="kondisi" required>
                    @foreach (['Baik', 'Rusak', 'Perlu Perbaikan'] as $option)
                        <option value="{{ $option }}" @selected(old('kondisi', $barang->kondisi) === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="lokasi">Lokasi</label>
                <input id="lokasi" name="lokasi" value="{{ old('lokasi', $barang->lokasi) }}" maxlength="100" required>
            </div>
            <div class="field">
                <label for="tanggal_input">Tanggal Input</label>
                <input id="tanggal_input" name="tanggal_input" type="date" value="{{ old('tanggal_input', optional($barang->tanggal_input)->format('Y-m-d') ?? $barang->tanggal_input) }}" required>
            </div>
        </div>
        <div class="actions">
            <button class="btn primary" type="submit">Simpan</button>
            <a class="btn ghost" href="{{ route('barang.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
