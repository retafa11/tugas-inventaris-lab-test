<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'nama_barang',
    'kode_barang',
    'kategori',
    'jumlah',
    'kondisi',
    'lokasi',
    'tanggal_input',
])]
class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected function casts(): array
    {
        return [
            'tanggal_input' => 'date',
        ];
    }

    #[BelongsTo]
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
