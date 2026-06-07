<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index()
    {
        $barang = Barang::query()
            ->where('user_id', Auth::id())
            ->orderBy('tanggal_input')
            ->orderBy('nama_barang')
            ->get();

        return view('laporan.index', [
            'barang' => $barang,
            'totalJumlah' => $barang->sum('jumlah'),
        ]);
    }
}
