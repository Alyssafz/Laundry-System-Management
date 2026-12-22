<?php
namespace App\Http\Controllers;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Facades\Excel;

class TransaksiController extends Controller
{
    private array $aturanHarga = [
        'total_kg' => 'required|numeric|min:0.1|max:1000',
        'hari' => 'required|in:1,2,3',
        'jenis' => 'required|in:cuci_setrika,cuci_lipat',
    ];

    public function dashboard() { return view('dashboard'); }
    public function create() { return view('tambah'); }

    // Data dashboard, dipanggil AJAX berkala
    public function data()
    {
        $belum = Transaksi::where('status', '!=', 'selesai');
        return response()->json([
            'belum' => (clone $belum)->count(),
            'setrika' => (clone $belum)->where('jenis', 'cuci_setrika')->count(),
            'lipat' => (clone $belum)->where('jenis', 'cuci_lipat')->count(),
            'rows' => Transaksi::with('pemroses')->where('status', 'proses')->latest('id')->take(10)->get()->map(fn ($t) => [
                'nota' => $t->no_nota, 'pelanggan' => $t->nama_pelanggan, 'telp' => $t->no_telp, 'karyawan' => $t->pemroses?->name ?? '-',
            ]),
        ]);
    }

    private function total(array $d): int
    {
        return (int) round($d['total_kg'] * Transaksi::HARGA[$d['jenis']][$d['hari']]);
    }

    public function hitung(Request $r)
    {
        return response()->json(['total' => $this->total($r->validate($this->aturanHarga))]);
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->aturanHarga + [
            'nama_kasir' => 'required|max:100',
            'nama_pelanggan' => 'required|max:100',
            'no_telp' => 'required|digits_between:10,15',
            'tanggal' => 'required|date_format:Y-m-d',
            'jam' => 'required|date_format:H:i',
        ]);
        $d['total_harga'] = $this->total($d); // dihitung ulang di server agar tidak bisa dimanipulasi
        $d['waktu_masuk'] = \Illuminate\Support\Carbon::parse("{$d['tanggal']} {$d['jam']}");
        $d['estimasi_selesai'] = $d['waktu_masuk']->copy()->addDays((int) $d['hari']);
        unset($d['tanggal'], $d['jam']);
        $t = Transaksi::create($d);

        return response()->json([
            'next' => Transaksi::nextNota(),
            'pdf' => route('transaksi.nota', [$t, 'pdf']),
            'xlsx' => route('transaksi.nota', [$t, 'xlsx']),
        ]);
    }

    // Daftar transaksi: search, filter/sorting, dan pagination
    public function index(Request $r)
    {
        $q = Transaksi::with('pemroses');
        if ($cari = trim((string) $r->query('cari'))) {
            $q->where(fn ($w) => $w->where('no_nota', 'like', "%$cari%")->orWhere('no_telp', 'like', "%$cari%"));
        }
        if (in_array($r->query('status'), ['antrian', 'proses', 'selesai'])) {
            $q->where('status', $r->query('status'));
        }
        match ($r->query('tanggal')) {
            'terdekat' => $q->orderBy('estimasi_selesai'),
            'terlama' => $q->orderByDesc('estimasi_selesai'),
            default => $q->latest('id'), // data terbaru paling atas
        };
        $data = $q->paginate(10);
        return view($r->ajax() ? 'tabel' : 'transaksi', compact('data'));
    }

    public function status(Request $r, Transaksi $transaksi)
    {
        $s = $r->validate(['status' => 'required|in:antrian,proses,selesai'])['status'];
        if ($s !== $transaksi->status) {
            $transaksi->status = $s;
            // Nama pemroses = akun yang menekan "proses"; kembali ke antrian = dikosongkan
            if ($s === 'proses') $transaksi->diproses_oleh = $r->user()->id;
            if ($s === 'antrian') $transaksi->diproses_oleh = null;
            $transaksi->save();
        }
        return response()->noContent();
    }

    public function update(Request $r, Transaksi $transaksi)
    {
        // Hanya nama dan no. telp yang boleh diubah
        $transaksi->update($r->validate([
            'nama_pelanggan' => 'required|max:100',
            'no_telp' => 'required|digits_between:10,15',
        ]));
        return response()->noContent();
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return response()->noContent();
    }

    public function nota(Transaksi $transaksi, string $format)
    {
        $nama = "nota-{$transaksi->no_nota}.{$format}";
        if ($format === 'pdf') {
            return Pdf::loadView('nota', ['t' => $transaksi])->setPaper('a5')->download($nama);
        }
        // XLSX memakai tampilan nota yang sama dengan PDF
        return Excel::download(new class($transaksi) implements FromView, ShouldAutoSize {
            public function __construct(private Transaksi $t) {}
            public function view(): View { return view('nota', ['t' => $this->t]); }
        }, $nama);
    }
}
