@extends('layout')
@section('isi')
<h3 class="mb-3">Rekap</h3>
<div class="kotak">
    <label class="periode mb-3">Periode<input type="month" id="periode" class="form-control" value="{{ $periode }}"></label>
    <div id="tabel" class="table-responsive">@include('tabel-rekap')</div>
</div>
@endsection
@push('js')
<script>
// Ganti bulan, tabel diperbarui tanpa reload
$('#periode').on('change', function () {
    if (this.value) $.get('{{ route('rekap') }}', { periode: this.value }, h => $('#tabel').html(h));
});
</script>
@endpush
