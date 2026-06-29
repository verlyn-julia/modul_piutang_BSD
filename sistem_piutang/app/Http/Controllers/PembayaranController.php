<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('pembayaran_piutang')
            ->join('piutang', 'pembayaran_piutang.id_piutang', '=', 'piutang.id')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->select(
                'pembayaran_piutang.*',
                'piutang.no_faktur',
                'konsumen.nama as nama_konsumen'
            );

        if ($request->search) {
            $query->where('konsumen.nama', 'like', '%' . $request->search . '%')
                  ->orWhere('piutang.no_faktur', 'like', '%' . $request->search . '%');
        }

        if ($request->bulan) {
            $query->whereMonth('pembayaran_piutang.tanggal_bayar', $request->bulan);
        }

        $pembayaran = $query->orderBy('pembayaran_piutang.tanggal_bayar', 'desc')->paginate(10);

        $totalBulanIni = DB::table('pembayaran_piutang')
            ->whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah_bayar');

        return view('pembayaran.index', compact('pembayaran', 'totalBulanIni'));
    }

    public function create(Request $request)
    {
        // Bisa diakses dari halaman piutang dengan id_piutang
        $piutangList = DB::table('piutang')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->where('piutang.status', '!=', 'lunas')
            ->select('piutang.*', 'konsumen.nama as nama_konsumen')
            ->orderBy('konsumen.nama')
            ->get();

        $selectedPiutang = null;
        if ($request->piutang_id) {
            $selectedPiutang = DB::table('piutang')
                ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
                ->where('piutang.id', $request->piutang_id)
                ->select('piutang.*', 'konsumen.nama as nama_konsumen')
                ->first();
        }

        return view('pembayaran.create', compact('piutangList', 'selectedPiutang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_piutang'   => 'required|integer|exists:piutang,id',
            'jumlah_bayar' => 'required|numeric|min:1',
            'tanggal_bayar' => 'required|date',
            'metode_bayar'  => 'required|in:tunai,transfer,cek',
            'catatan'       => 'nullable|string|max:255',
        ], [
            'id_piutang.required'    => 'Pilih piutang yang akan dibayar.',
            'jumlah_bayar.required'  => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.min'       => 'Jumlah bayar minimal Rp 1.',
            'tanggal_bayar.required' => 'Tanggal bayar wajib diisi.',
            'metode_bayar.required'  => 'Metode pembayaran wajib dipilih.',
        ]);

        $piutang = DB::table('piutang')->where('id', $request->id_piutang)->first();
        if (!$piutang || $piutang->status === 'lunas') {
            return back()->with('error', 'Piutang tidak ditemukan atau sudah lunas.');
        }

        if ($request->jumlah_bayar > $piutang->sisa_piutang) {
            return back()->with('error', 'Jumlah bayar tidak boleh melebihi sisa piutang (Rp ' . number_format($piutang->sisa_piutang, 0, ',', '.') . ').');
        }

        // Insert pembayaran
        DB::table('pembayaran_piutang')->insert([
            'id_piutang'   => $request->id_piutang,
            'jumlah_bayar' => $request->jumlah_bayar,
            'tanggal_bayar' => $request->tanggal_bayar,
            'metode_bayar'  => $request->metode_bayar,
            'catatan'       => $request->catatan,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        // Update sisa piutang
        $sisaBaru = $piutang->sisa_piutang - $request->jumlah_bayar;
        $statusBaru = $sisaBaru <= 0 ? 'lunas' : 'sebagian';

        DB::table('piutang')->where('id', $request->id_piutang)->update([
            'sisa_piutang' => max(0, $sisaBaru),
            'status'       => $statusBaru,
            'updated_at'   => now(),
        ]);

        $pesan = $statusBaru === 'lunas'
            ? 'Pembayaran berhasil! Piutang telah LUNAS.'
            : 'Pembayaran berhasil! Sisa piutang: Rp ' . number_format(max(0, $sisaBaru), 0, ',', '.');

        return redirect()->route('pembayaran.index')->with('success', $pesan);
    }

    public function show($id)
    {
        $pembayaran = DB::table('pembayaran_piutang')
            ->join('piutang', 'pembayaran_piutang.id_piutang', '=', 'piutang.id')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->select('pembayaran_piutang.*', 'piutang.no_faktur', 'piutang.total_piutang', 'konsumen.nama as nama_konsumen')
            ->where('pembayaran_piutang.id', $id)
            ->first();

        if (!$pembayaran) abort(404);

        return view('pembayaran.show', compact('pembayaran'));
    }

    public function destroy($id)
    {
        $pembayaran = DB::table('pembayaran_piutang')->where('id', $id)->first();
        if (!$pembayaran) abort(404);

        // Kembalikan sisa piutang
        $piutang = DB::table('piutang')->where('id', $pembayaran->id_piutang)->first();
        if ($piutang) {
            $sisaBaru = $piutang->sisa_piutang + $pembayaran->jumlah_bayar;
            $statusBaru = $sisaBaru >= $piutang->total_piutang ? 'belum_bayar' : 'sebagian';
            DB::table('piutang')->where('id', $pembayaran->id_piutang)->update([
                'sisa_piutang' => $sisaBaru,
                'status'       => $statusBaru,
                'updated_at'   => now(),
            ]);
        }

        DB::table('pembayaran_piutang')->where('id', $id)->delete();
        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus dan sisa piutang dikembalikan.');
    }
}
