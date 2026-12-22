@extends('layout')
@section('isi')
<h3 class="mb-3">Transaksi</h3>
<div class="kotak">
    <div class="d-flex gap-2 mb-3">
        <input type="search" id="cari" class="form-control" placeholder="Cari no. nota atau no. telp">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#filter">Filter</button>
    </div>
    <div id="tabel">@include('tabel')</div>
</div>

<div class="modal fade" id="filter" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Filter laporan <span id="aktif" class="badge bg-light text-success">0 aktif</span></h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
            <div class="col-12 seksi">Pengaturan laporan</div>
            <label class="col-6">Tanggal
                <select id="f-tanggal" class="form-select">
                    <option value="">Semua</option><option value="terdekat">Estimasi terdekat</option><option value="terlama">Estimasi terlama</option>
                </select></label>
            <label class="col-6">Status
                <select id="f-status" class="form-select">
                    <option value="">Semua</option><option value="antrian">Antrian</option><option value="proses">Proses</option><option value="selesai">Selesai</option>
                </select></label>
        </div>
        <div class="modal-footer">
            <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button id="terapkan" class="btn btn-primary" data-bs-dismiss="modal">Terapkan</button>
        </div>
    </div></div>
</div>

<div class="modal fade" id="edit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><form id="form-edit" class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit transaksi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body row g-2">
            @foreach (['no_nota'=>'No. nota','nama_kasir'=>'Nama kasir','order'=>'Tanggal order','estimasi'=>'Estimasi selesai','nama_pelanggan'=>'Nama pelanggan','no_telp'=>'No. telp','kg'=>'Total kg','hari'=>'Lama selesai','jenis'=>'Pilihan laundry','harga'=>'Total harga','status'=>'Status'] as $n => $label)
                <label class="col-6">{{ $label }}
                    {{-- Selain nama dan no. telp dikunci (abu-abu) --}}
                    <input name="{{ $n }}" class="form-control" @disabled(!in_array($n, ['nama_pelanggan','no_telp'])) required>
                </label>
            @endforeach
        </div>
        <div class="modal-footer">
            <button type="button" id="hapus" class="btn btn-danger">Hapus</button>
            <button class="btn btn-success">Simpan</button>
        </div>
    </form></div>
</div>
@endsection
@push('js')
<script>
let halaman = 1, filter = { tanggal: '', status: '' }, id, req, tunda;
const modalEdit = new bootstrap.Modal('#edit');

// Ambil ulang tabel lewat AJAX
function muat(p = halaman) {
    halaman = p;
    if (req) req.abort();
    req = $.get('{{ route('transaksi.index') }}', { ...filter, cari: $('#cari').val(), page: p }, html => $('#tabel').html(html));
}
const gagal = x => alert(x.responseJSON?.message ?? 'Proses gagal.');

$('#cari').on('input', () => { clearTimeout(tunda); tunda = setTimeout(() => muat(1), 300); }); // search
$('#tabel').on('click', '.pagination a', function (e) { // pagination tanpa reload
    e.preventDefault();
    muat(new URL(this.href).searchParams.get('page'));
});
// Saat popup dibuka, tampilkan filter yang sedang dipakai (Batal = tidak berubah)
$('#filter').on('show.bs.modal', () => { $('#f-tanggal').val(filter.tanggal); $('#f-status').val(filter.status); });
$('#terapkan').on('click', () => {
    filter = { tanggal: $('#f-tanggal').val(), status: $('#f-status').val() };
    $('#aktif').text(Object.values(filter).filter(Boolean).length + ' aktif');
    muat(1);
});
$('#tabel').on('click', '.status', function () { // ubah status
    $.post(`{{ url('transaksi') }}/${$(this).data('id')}/status`, { _method: 'PATCH', status: $(this).data('status') })
        .done(() => muat()).fail(gagal);
});
$('#tabel').on('click', '.edit', function () {
    const isi = $(this).data('isi');
    id = isi.id;
    $('#form-edit input').each((_, el) => el.value = isi[el.name]);
    modalEdit.show();
});
function kirim(data) {
    $.post(`{{ url('transaksi') }}/${id}`, data).done(() => { modalEdit.hide(); muat(); }).fail(gagal);
}
$('#form-edit').on('submit', function (e) { e.preventDefault(); kirim($(this).serialize() + '&_method=PUT'); });
$('#hapus').on('click', () => { if (confirm('Hapus transaksi ini?')) kirim({ _method: 'DELETE' }); });
</script>
@endpush
