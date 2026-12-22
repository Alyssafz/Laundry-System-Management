@extends('layout')
@section('isi')
<h3 class="mb-3">Beranda</h3>
<div class="row g-3 mb-4">
    @foreach (['belum' => 'Belum selesai', 'setrika' => 'Perlu disetrika', 'lipat' => 'Hanya perlu dilipat'] as $id => $label)
        <div class="col-md-4"><div class="kotak">{{ $label }}<strong id="{{ $id }}">0</strong></div></div>
    @endforeach
</div>
<div class="kotak table-responsive">
    <table class="table mb-0">
        <thead><tr><th>No. nota</th><th>Nama pelanggan</th><th>No. telp</th><th>Diproses oleh</th></tr></thead>
        <tbody id="isi-tabel"></tbody>
    </table>
</div>
@endsection
@push('js')
<script>
function muat() {
    $.get('{{ route('dashboard.data') }}', function (d) {
        $('#belum').text(d.belum); $('#setrika').text(d.setrika); $('#lipat').text(d.lipat);
        const baris = d.rows.map(r => $('<tr>').append(
            [r.nota, r.pelanggan, r.telp, r.karyawan].map(v => $('<td>').text(v)))); // .text() mencegah XSS
        $('#isi-tabel').empty().append(baris.length ? baris : '<tr><td colspan="4">Belum ada pesanan yang diproses.</td></tr>');
    });
}
muat();
setInterval(muat, 5000); // real time: perbarui tiap 5 detik
</script>
@endpush
