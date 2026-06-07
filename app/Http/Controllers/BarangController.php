<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kondisi = $request->query('kondisi');

        $barang = Barang::query()
            ->where('user_id', Auth::id())
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->when($kondisi, fn ($query, $kondisi) => $query->where('kondisi', $kondisi))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('barang.index', compact('barang', 'search', 'kondisi'));
    }

    public function create()
    {
        return view('barang.form', [
            'barang' => new Barang(['tanggal_input' => now()->toDateString()]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['user_id'] = Auth::id();

        Barang::query()->create($data);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $this->authorizeOwner($barang);

        return view('barang.form', [
            'barang' => $barang,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        $this->authorizeOwner($barang);

        $barang->update($this->validatedData($request));

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $this->authorizeOwner($barang);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_barang' => ['required', 'string', 'max:100'],
            'kode_barang' => ['required', 'string', 'max:50'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'in:Baik,Rusak,Perlu Perbaikan'],
            'lokasi' => ['required', 'string', 'max:100'],
            'tanggal_input' => ['required', 'date'],
        ]);
    }

    private function authorizeOwner(Barang $barang): void
    {
        abort_if($barang->user_id !== Auth::id(), 403, 'Data tidak ditemukan atau Anda tidak memiliki akses.');
    }
}
