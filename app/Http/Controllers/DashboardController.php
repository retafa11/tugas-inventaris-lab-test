<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        return view('dashboard', [
            'totalBarang' => Barang::query()->where('user_id', $userId)->count(),
            'totalBaik' => Barang::query()->where('user_id', $userId)->where('kondisi', 'Baik')->count(),
            'totalBermasalah' => Barang::query()
                ->where('user_id', $userId)
                ->whereIn('kondisi', ['Rusak', 'Perlu Perbaikan'])
                ->count(),
            'barangTerbaru' => Barang::query()
                ->where('user_id', $userId)
                ->latest('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
