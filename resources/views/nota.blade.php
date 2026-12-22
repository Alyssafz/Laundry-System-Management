<table style="width:100%; font-family:sans-serif; font-size:13px">
    <tr><th colspan="2" style="font-size:18px">NOTA LAUNDRY</th></tr>
    @foreach ([
        'No. Nota' => $t->no_nota,
        'Tanggal transaksi' => $t->waktu_masuk->format('d/m/Y'),
        'Jam' => $t->waktu_masuk->format('H:i'),
        'Nama kasir' => $t->nama_kasir,
        'Nama pelanggan' => $t->nama_pelanggan,
        'Pilihan laundry' => $t->jenis === 'cuci_setrika' ? 'Cuci Setrika' : 'Cuci Lipat',
        'No. telp' => substr($t->no_telp, 0, -4) . 'xxxx', // 4 digit terakhir disensor
        'Total berat' => (float) $t->total_kg . ' kg',
        'Lama pengerjaan' => $t->hari . ' hari',
        'Harga per kg' => 'Rp ' . number_format(\App\Models\Transaksi::HARGA[$t->jenis][$t->hari], 0, ',', '.'),
        'Estimasi selesai' => $t->estimasi_selesai->format('d/m/Y, H:i'),
    ] as $label => $isi)
        <tr><td>{{ $label }}</td><td>{{ $isi }}</td></tr>
    @endforeach
    <tr><td colspan="2">&nbsp;</td></tr>
    {{-- Subtotal = total karena tidak ada pajak --}}
    <tr><td>Subtotal</td><td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td></tr>
    <tr><td><b>Total</b></td><td><b>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</b></td></tr>
</table>
