@extends('layout')
@section('isi')
<h3 class="mb-3">Data karyawan</h3>
<div class="kotak">
    <input type="search" id="cari" class="form-control mb-3" placeholder="Cari nama karyawan">
    <div id="tabel">@include('tabel-karyawan')</div>
</div>
<div class="modal fade" id="edit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><form id="form-edit" class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit karyawan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <label class="w-100 mb-2">Nama<input name="name" id="name" class="form-control" maxlength="100" required></label>
            <label class="w-100">No. telp<input name="no_telp" id="telp" class="form-control" inputmode="numeric" pattern="[0-9]{10,15}"></label>
        </div>
        <div class="modal-footer"><button class="btn btn-success">Simpan</button></div>
    </form></div>
</div>
@endsection
@push('js')
<script>
const modal = new bootstrap.Modal('#edit');
let id, halaman = 1, req, tunda;
// Ambil ulang tabel lewat AJAX
function muat(p = halaman) {
    halaman = p;
    if (req) req.abort();
    req = $.get('{{ route('karyawan') }}', { cari: $('#cari').val(), page: p }, h => $('#tabel').html(h));
}
$('#cari').on('input', () => { clearTimeout(tunda); tunda = setTimeout(() => muat(1), 300); });
$('#tabel').on('click', '.pagination a', function (e) {
    e.preventDefault();
    muat(new URL(this.href).searchParams.get('page'));
});
$('#tabel').on('click', '.edit', function () {
    id = $(this).data('id');
    $('#name').val($(this).attr('data-name'));
    $('#telp').val($(this).attr('data-telp')); // attr() menjaga angka 0 di depan
    modal.show();
});
// Konfirmasi dulu sebelum menghapus akun
$('#tabel').on('click', '.hapus', function () {
    if (!confirm(`Hapus akun ${$(this).attr('data-name')}?`)) return;
    $.post(`{{ url('karyawan') }}/${$(this).data('id')}`, { _method: 'DELETE' })
        .done(() => muat(1))
        .fail(x => alert(x.responseJSON?.message ?? 'Gagal menghapus.'));
});
$('#form-edit').on('submit', function (e) {
    e.preventDefault();
    $.post(`{{ url('karyawan') }}/${id}`, $(this).serialize() + '&_method=PUT')
        .done(() => { modal.hide(); muat(); })
        .fail(x => alert(x.responseJSON?.message ?? 'Gagal menyimpan.'));
});
</script>
@endpush
