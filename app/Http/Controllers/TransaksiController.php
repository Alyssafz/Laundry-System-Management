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
            'rows' => (clone $belum)->latest('id')->take(10)->get()->map(fn ($t) => [
                'nota' => $t->no_nota, 'pelanggan' => $t->nama_pelanggan, 'kasir' => $t->nama_kasir,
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
            'tanggal' => 'required|date_format:Y-m-d',
            'jam' => 'required|date_format:H:i',
        ]);
        $d['total_harga'] = $this->total($d); // dihitung ulang di server agar tidak bisa dimanipulasi
        $d['waktu_masuk'] = \Illuminate\Support\Carbon::parse("{$d['tanggal']} {$d['jam']}");
        $d['estimasi_selesai'] = $d['waktu_masuk']->copy()->addDays((int) $d['hari']);
        unset($d['tanggal'], $d['jam']);
        $t = Transaksi::create($d);

        return response()->json([
            'pdf' => route('transaksi.nota', [$t, 'pdf']),
            'xlsx' => route('transaksi.nota', [$t, 'xlsx']),
        ]);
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
