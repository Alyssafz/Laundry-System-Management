@extends('layout')
@section('isi')
<h3 class="mb-3 text-center">Profil</h3>
<div class="kotak mx-auto text-center" style="max-width:420px">
    <img id="gambar" class="foto mb-3" alt="Foto profil"
        src="{{ $user->foto ? asset('storage/' . $user->foto) : 'https://ui-avatars.com/api/?size=140&name=' . urlencode($user->name) }}">
    <input type="file" id="foto" class="form-control mb-1" accept="image/png,image/jpeg,image/webp">
    <div id="info" class="small mb-3">JPG, PNG, atau WEBP, maksimal 2 MB</div>
    {{-- Nama dan email dikunci --}}
    <label class="w-100 text-start mb-2">Nama<input class="form-control" value="{{ $user->name }}" disabled></label>
    <label class="w-100 text-start">Email<input class="form-control" value="{{ $user->email }}" disabled></label>
</div>
@endsection
@push('js')
<script>
// Upload foto otomatis lewat AJAX setelah file dipilih
$('#foto').on('change', function () {
    if (!this.files.length) return;
    const data = new FormData();
    data.append('foto', this.files[0]);
    $('#info').text('Mengunggah...');
    $.ajax({ url: '{{ route('profil.foto') }}', method: 'POST', data, processData: false, contentType: false })
        .done(r => { $('#gambar').attr('src', r.url); $('#info').text('Foto berhasil diperbarui.'); })
        .fail(x => $('#info').text(x.responseJSON?.message ?? 'Upload gagal.'));
});
</script>
@endpush
