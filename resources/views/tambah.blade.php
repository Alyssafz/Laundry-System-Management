@extends('layout')
@section('isi')
<h3 class="mb-3">Tambah transaksi</h3>
<div id="pesan" class="alert alert-danger d-none"></div>
<form id="form" class="kotak row g-3">
    <div class="col-12">No. nota<input id="nota" class="form-control" value="{{ \App\Models\Transaksi::nextNota() }}" readonly></div>
    <div class="col-md-6">Nama kasir<input name="nama_kasir" class="form-control" required></div>
    <div class="col-md-6">Nama pelanggan<input name="nama_pelanggan" class="form-control" required></div>
    <div class="col-12">No. telp<input type="tel" name="no_telp" class="form-control" inputmode="numeric" pattern="[0-9]{10,15}" title="10-15 digit angka" required></div>
    <div class="col-md-6">Tanggal<input type="date" name="tanggal" id="tanggal" class="form-control" required></div>
    <div class="col-md-6">Jam<input type="time" name="jam" id="jam" class="form-control" required></div>
    <div class="col-md-4">Total (kg)<input type="number" name="total_kg" id="kg" min="0.1" step="0.1" class="form-control hitung" required></div>
    <div class="col-md-4">Lama selesai
        <select name="hari" id="hari" class="form-select hitung" required>
            <option value="">Pilih</option><option value="1">1 hari</option><option value="2">2 hari</option><option value="3">3 hari</option>
        </select></div>
    <div class="col-md-4">Pilihan laundry
        <select name="jenis" id="jenis" class="form-select hitung" required>
            <option value="">Pilih</option><option value="cuci_setrika">Cuci setrika</option><option value="cuci_lipat">Cuci lipat</option>
        </select></div>
    <div class="col-md-6">Total harga<input id="harga" class="form-control" readonly></div>
    <div class="col-md-6">Estimasi selesai<input id="estimasi" class="form-control" readonly></div>
    <div class="col-12"><button id="simpan" class="btn btn-primary">Simpan</button></div>
</form>

<div class="modal fade" id="popup" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content text-center p-4">
        <h4>Transaksi dibuat</h4>
        <div class="d-flex gap-2 justify-content-center my-3">
            <a id="pdf" class="btn btn-danger">Cetak nota (PDF)</a>
            <a id="xlsx" class="btn btn-success">Cetak nota (XLSX)</a>
        </div>
        <button class="btn btn-link" data-bs-dismiss="modal">Tutup</button>
    </div></div>
</div>
@endsection
@push('js')
<script>
const dua = n => String(n).padStart(2, '0');

// Jam terisi otomatis setelah tanggal dipilih
$('#tanggal').on('change', function () {
    const s = new Date();
    $('#jam').val(dua(s.getHours()) + ':' + dua(s.getMinutes()));
    estimasi();
});

// Estimasi = tanggal + jam + jumlah hari
function estimasi() {
    const tgl = $('#tanggal').val(), jam = $('#jam').val(), hari = Number($('#hari').val());
    if (!tgl || !jam || !hari) return $('#estimasi').val('');
    const d = new Date(tgl + 'T' + jam);
    d.setDate(d.getDate() + hari);
    $('#estimasi').val(`${dua(d.getDate())}/${dua(d.getMonth() + 1)}/${d.getFullYear()}, ${jam}`);
}
$('#jam, #hari').on('change input', estimasi);

// Total harga dihitung server lewat AJAX
let req;
$('.hitung').on('change input', function () {
    if (req) req.abort(); // batalkan request lama agar hasil tidak tertukar
    $('#harga').val('');
    if (!$('#kg').val() || !$('#hari').val() || !$('#jenis').val()) return;
    req = $.post('{{ route('transaksi.hitung') }}',
        { total_kg: $('#kg').val(), hari: $('#hari').val(), jenis: $('#jenis').val() },
        r => $('#harga').val('Rp ' + r.total.toLocaleString('id-ID')));
});

// Simpan tanpa reload, lalu tampilkan popup
$('#form').on('submit', function (e) {
    e.preventDefault();
    $('#pesan').addClass('d-none');
    $('#simpan').prop('disabled', true); // cegah dobel klik
    $.post('{{ route('transaksi.store') }}', $(this).serialize())
        .done(r => {
            $('#pdf').attr('href', r.pdf); $('#xlsx').attr('href', r.xlsx);
            new bootstrap.Modal('#popup').show();
            $('#form')[0].reset();
            $('#nota').val(r.next);
        })
        .fail(x => $('#pesan').text(x.responseJSON?.message ?? 'Gagal menyimpan.').removeClass('d-none'))
        .always(() => $('#simpan').prop('disabled', false));
});
</script>
@endpush
