<?php
namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller implements HasMiddleware
{
    // Semua fungsi di controller ini hanya untuk admin
    public static function middleware(): array
    {
        return [function (Request $r, Closure $next) {
            abort_unless($r->user()->role === 'admin', 403);
            return $next($r);
        }];
    }

    public function karyawan(Request $r)
    {
        $data = User::where('role', 'karyawan')
            ->where('name', 'like', '%' . $r->query('cari') . '%') // search nama
            ->orderBy('name')->paginate(10);
        return view($r->ajax() ? 'tabel-karyawan' : 'karyawan', compact('data'));
    }

    public function update(Request $r, User $user)
    {
        abort_unless($user->role === 'karyawan', 404);
        // Email tidak ikut diubah
        $user->forceFill($r->validate([
            'name' => 'required|max:100',
            'no_telp' => 'nullable|digits_between:10,15',
        ]))->save();
        return response()->noContent();
    }

    // Hapus akun karyawan beserta fotonya; email bisa didaftarkan ulang
    public function destroy(User $user)
    {
        abort_unless($user->role === 'karyawan', 404);
        if ($user->foto) Storage::disk('public')->delete($user->foto);
        $user->delete();
        return response()->noContent();
    }

    public function rekap(Request $r)
    {
        $periode = $r->validate(['periode' => 'nullable|date_format:Y-m'])['periode'] ?? now()->format('Y-m');
        [$tahun, $bulan] = explode('-', $periode);
        // Hitung pesanan per karyawan berdasarkan bulan tanggal order
        $hitung = fn (string $status) => Transaksi::selectRaw('count(*)')
            ->whereColumn('diproses_oleh', 'users.id')->where('status', $status)
            ->whereYear('waktu_masuk', $tahun)->whereMonth('waktu_masuk', $bulan);
        $data = User::select('users.*')->where('role', 'karyawan')
            ->addSelect(['proses' => $hitung('proses'), 'selesai' => $hitung('selesai')])
            ->orderBy('name')->get();
        return view($r->ajax() ? 'tabel-rekap' : 'rekap', compact('data', 'periode'));
    }
}
