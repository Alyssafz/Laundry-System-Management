@extends('layout')
@section('isi')
<div class="kotak mx-auto mt-5" style="max-width:400px">
    <h4 class="mb-3">{{ $daftar ? 'Daftar akun' : 'Masuk' }}</h4>
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <form method="post" action="{{ $daftar ? route('register') : route('login') }}">
        @csrf
        @if ($daftar) <input name="name" class="form-control mb-2" placeholder="Nama" value="{{ old('name') }}" required> @endif
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        @if ($daftar) <input type="password" name="password_confirmation" class="form-control mb-2" placeholder="Ulangi password" required> @endif
        <button class="btn btn-primary w-100">{{ $daftar ? 'Daftar' : 'Masuk' }}</button>
    </form>
    <a class="d-block mt-3" href="{{ $daftar ? route('login') : route('register') }}">{{ $daftar ? 'Sudah punya akun? Masuk' : 'Belum punya akun? Daftar' }}</a>
</div>
@endsection
