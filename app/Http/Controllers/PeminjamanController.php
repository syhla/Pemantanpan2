<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\PeminjamanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // =========================
    // ADMIN VIEW - Semua transaksi
    // =========================
    public function indexAdmin()
    {
        $data = Peminjaman::with(['anggota.user','details.buku'])
                    ->latest()
                    ->get();

        return view('admin.peminjaman.index', compact('data'));
    }

    // =========================
    // USER VIEW - Peminjaman milik user login
    // =========================
    public function index()
    {
        $data = Peminjaman::where('anggota_id', auth()->user()->anggota->id)
                    ->with('details.buku')
                    ->latest()
                    ->get();

        return view('user.peminjaman.index', compact('data'));
    }

    // =========================
    // FORM PEMINJAMAN (USER)
    // =========================
    public function create()
    {
        $bukus = Buku::all(); // Semua buku bisa dipinjam
        $anggota = auth()->user()->anggota;

        return view('user.peminjaman.create', compact('bukus','anggota'));
    }

    // =========================
    // SIMPAN PEMINJAMAN (USER)
    // =========================
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $peminjaman = Peminjaman::create([
                'anggota_id' => auth()->user()->anggota->id,
                'tanggal_pinjam' => now(),
                'status' => 'dipinjam'
            ]);

            foreach ($request->buku_id as $buku_id) {
                PeminjamanDetail::create([
                    'peminjaman_id' => $peminjaman->id,
                    'buku_id' => $buku_id,
                    'qty' => 1 // digital, selalu 1
                ]);
            }

            DB::commit();

            return redirect()->route('peminjaman.index')
                ->with('success', 'Buku berhasil dipinjam');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // =========================
    // KEMBALIKAN BUKU (USER/ADMIN)
    // =========================
    public function kembali($id)
    {
        $trx = Peminjaman::with('details.buku')->findOrFail($id);

        // Tidak perlu update stok, karena buku digital
        $trx->update([
            'status' => 'kembali',
            'tanggal_kembali' => now()
        ]);

        return back()->with('success','Buku dikembalikan');
    }
}
