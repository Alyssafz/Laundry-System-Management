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

    // Nomor nota berurutan: FMLK0001, FMLK0002, ...
    public static function nextNota(): string
    {
        $terakhir = (int) substr((string) static::latest('id')->value('no_nota'), 4);
        return 'FMLK' . str_pad($terakhir + 1, 4, '0', STR_PAD_LEFT);
    }

    protected static function booted(): void
    {
        static::creating(fn ($t) => $t->no_nota = static::nextNota());
    }

    public function pemroses()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }
}
