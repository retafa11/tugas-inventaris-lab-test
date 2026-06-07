@extends('layouts.app', ['title' => 'Laporan Barang'])

@section('content')
<div class="page-head">
    <div>
        <h1>Laporan Barang</h1>
        <p>Petugas: {{ auth()->user()->name }} | Tanggal cetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
    <button class="btn primary no-print" onclick="window.print()" type="button">Cetak Laporan</button>
</div>

<section class="card">
    <h2 class="print-only">Sistem Inventaris Barang Laboratorium RPL</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
                    <th>Tanggal Input</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_barang }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ $item->kondisi }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ $item->tanggal_input->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Belum ada data barang untuk dicetak.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4">Total Jumlah Barang</th>
                    <th colspan="4">{{ $totalJumlah }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</section>
@endsection
