@extends('layouts.app', ['title' => 'Data Barang'])

@section('content')
<div class="page-head">
    <div>
        <h1>Data Barang</h1>
        <p>Daftar inventaris yang hanya terhubung dengan akun {{ auth()->user()->name }}.</p>
    </div>
    <a class="btn primary" href="{{ route('barang.create') }}">Tambah Barang</a>
</div>

<form class="toolbar" method="get" action="{{ route('barang.index') }}">
    <div class="field">
        <label for="search">Cari barang</label>
        <input id="search" name="search" value="{{ $search }}" placeholder="Nama, kode, kategori, lokasi">
    </div>
    <div class="field">
        <label for="kondisi">Kondisi</label>
        <select id="kondisi" name="kondisi">
            <option value="">Semua kondisi</option>
            @foreach (['Baik', 'Rusak', 'Perlu Perbaikan'] as $option)
                <option value="{{ $option }}" @selected($kondisi === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn primary" type="submit">Filter</button>
    <a class="btn ghost" href="{{ route('barang.index') }}">Reset</a>
</form>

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
                <th>Tanggal Input</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barang as $item)
                <tr>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>@include('partials.kondisi', ['kondisi' => $item->kondisi])</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->tanggal_input->format('d/m/Y') }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn warning" href="{{ route('barang.edit', $item) }}">Edit</a>
                            <form method="post" action="{{ route('barang.destroy', $item) }}" onsubmit="return confirm('Hapus data barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Data barang belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $barang->links() }}</div>
@endsection
