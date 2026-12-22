<div class="table-responsive">
<table class="table align-middle text-nowrap">
    <thead><tr>
        @foreach (['Action','No. nota','Tanggal order','Estimasi selesai','Nama pelanggan','No. telp','Total kg','Pilihan laundry','Status','Diproses oleh'] as $judul)
            <th>{{ $judul }}</th>
        @endforeach
    </tr></thead>
    <tbody>
    @forelse ($data as $t)
        @php
            $jenis = $t->jenis === 'cuci_setrika' ? 'Cuci setrika' : 'Cuci lipat';
            // Isi form edit
            $isi = [
                'id' => $t->id, 'no_nota' => $t->no_nota, 'nama_kasir' => $t->nama_kasir,
                'order' => $t->waktu_masuk->format('d/m/Y, H:i'), 'estimasi' => $t->estimasi_selesai->format('d/m/Y, H:i'),
                'nama_pelanggan' => $t->nama_pelanggan, 'no_telp' => $t->no_telp,
                'kg' => (float) $t->total_kg . ' kg', 'hari' => $t->hari . ' hari', 'jenis' => $jenis,
                'harga' => 'Rp ' . number_format($t->total_harga, 0, ',', '.'), 'status' => $t->status,
            ];
        @endphp
        <tr>
            <td><button class="btn btn-primary btn-sm edit" data-isi="{{ json_encode($isi) }}">Edit</button></td>
            <td>{{ $t->no_nota }}</td>
            <td>{{ $isi['order'] }}</td>
            <td>{{ $isi['estimasi'] }}</td>
            <td>{{ $t->nama_pelanggan }}</td>
            <td>{{ $t->no_telp }}</td>
            <td>{{ $isi['kg'] }}</td>
            <td>{{ $jenis }}</td>
            <td>
                <div class="d-flex flex-column gap-1">
                @foreach (['antrian' => 'danger', 'proses' => 'orange', 'selesai' => 'success'] as $s => $warna)
                    <button class="badge border-0 status bg-{{ $t->status === $s ? $warna : 'secondary bg-opacity-50' }}"
                        data-id="{{ $t->id }}" data-status="{{ $s }}">{{ ucfirst($s) }}</button>
                @endforeach
                </div>
            </td>
            <td>{{ $t->pemroses?->name }}</td>
        </tr>
    @empty
        <tr><td colspan="10">Data tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $data->links('pagination::bootstrap-5') }}
