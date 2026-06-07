@extends('layouts.app', ['title' => 'Dashboard Inventaris'])

@section('content')
<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p>Selamat datang, {{ auth()->user()->name }}. Ringkasan ini hanya menghitung barang milik akun Anda.</p>
    </div>
    <a class="btn primary" href="{{ route('barang.create') }}">Tambah Barang</a>
</div>

<section class="grid stats">
    <div class="card">
        <p>Total Barang</p>
        <div class="stat-number">{{ $totalBarang }}</div>
    </div>
    <div class="card">
        <p>Kondisi Baik</p>
        <div class="stat-number">{{ $totalBaik }}</div>
    </div>
    <div class="card">
        <p>Rusak / Perlu Perbaikan</p>
        <div class="stat-number">{{ $totalBermasalah }}</div>
    </div>
</section>

<br>
<section class="card">
    <div class="page-head" style="margin-bottom:12px;">
        <div>
            <h2>5 Barang Terbaru</h2>
            <p>Data terbaru yang dicatat oleh {{ auth()->user()->name }}.</p>
        </div>
        <a class="btn ghost" href="{{ route('barang.index') }}">Lihat Semua</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangTerbaru as $item)
                    <tr>
                        <td>{{ $item->kode_barang }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>@include('partials.kondisi', ['kondisi' => $item->kondisi])</td>
                        <td>{{ $item->lokasi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada barang inventaris.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
