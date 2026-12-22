<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index(Request $r)
    {
        abort_unless($r->user()->role === 'karyawan', 403);
        return view('profil', ['user' => $r->user()]);
    }

    public function foto(Request $r)
    {
        abort_unless($r->user()->role === 'karyawan', 403);
        $r->validate(['foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $user = $r->user();
        $lama = $user->foto;
        $user->forceFill(['foto' => $r->file('foto')->store('foto', 'public')])->save();
        if ($lama) Storage::disk('public')->delete($lama); // hapus foto lama
        return response()->json(['url' => asset('storage/' . $user->foto)]);
    }
}
