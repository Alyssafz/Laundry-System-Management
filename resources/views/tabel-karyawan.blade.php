<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Nama karyawan</th><th>Email</th><th>No. telp</th><th>Action</th></tr></thead>
    <tbody>
    @forelse ($data as $u)
        <tr>
            <td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->no_telp }}</td>
            <td><button class="btn btn-primary btn-sm edit" data-id="{{ $u->id }}" data-name="{{ $u->name }}" data-telp="{{ $u->no_telp }}">Edit</button>
                <button class="btn btn-danger btn-sm hapus" data-id="{{ $u->id }}" data-name="{{ $u->name }}">Hapus</button></td>
        </tr>
    @empty
        <tr><td colspan="4">Karyawan tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $data->links('pagination::bootstrap-5') }}
