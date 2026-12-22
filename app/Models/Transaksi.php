<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // Daftar harga per kg: [jenis][lama hari]
    public const HARGA = [
        'cuci_setrika' => [1 => 9000, 2 => 7000, 3 => 5000],
        'cuci_lipat'   => [1 => 7000, 2 => 5000, 3 => 3000],
    ];

    protected $guarded = ['id'];
    protected $casts = ['waktu_masuk' => 'datetime', 'estimasi_selesai' => 'datetime'];

    public function getNoNotaAttribute(): string
    {
        return 'LD-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }
}
