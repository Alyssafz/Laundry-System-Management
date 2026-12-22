<table class="table mb-0">
    <thead><tr><th>Nama karyawan</th><th>Pesanan sedang diproses</th><th>Pesanan selesai</th></tr></thead>
    <tbody>
    @forelse ($data as $u)
        <tr><td>{{ $u->name }}</td><td>{{ $u->proses }}</td><td>{{ $u->selesai }}</td></tr>
    @empty
        <tr><td colspan="3">Belum ada karyawan.</td></tr>
    @endforelse
    </tbody>
</table>
