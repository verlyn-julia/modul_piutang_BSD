<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PiutangController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('piutang')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->select('piutang.*', 'konsumen.nama as nama_konsumen', 'konsumen.no_telp');

        // Filter pencarian
        if ($request->search) {
            $query->where('konsumen.nama', 'like', '%' . $request->search . '%');
        }

        // Filter status
        if ($request->status && $request->status !== 'semua') {
            $query->where('piutang.status', $request->status);
        }

        $piutang = $query->orderBy('piutang.created_at', 'desc')->paginate(10);

        // Summary stats
        $stats = [
            'total_aktif'   => DB::table('piutang')->where('status', '!=', 'lunas')->sum('sisa_piutang'),
            'total_lunas'   => DB::table('piutang')->where('status', 'lunas')->count(),
            'jatuh_tempo'   => DB::table('piutang')->where('status', '!=', 'lunas')->where('jatuh_tempo', '<', now())->count(),
        ];

        return view('piutang.index', compact('piutang', 'stats'));
    }

    public function create()
    {
        $konsumen = DB::table('konsumen')->orderBy('nama')->get();
        return view('piutang.create', compact('konsumen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_konsumen'   => 'required|integer|exists:konsumen,id',
            'no_faktur'     => 'required|string|max:50|unique:piutang,no_faktur',
            'total_piutang' => 'required|numeric|min:1',
            'jatuh_tempo'   => 'required|date|after:today',
            'keterangan'    => 'nullable|string|max:255',
        ], [
            'id_konsumen.required'   => 'Konsumen wajib dipilih.',
            'no_faktur.required'     => 'Nomor faktur wajib diisi.',
            'no_faktur.unique'       => 'Nomor faktur sudah digunakan.',
            'total_piutang.required' => 'Total piutang wajib diisi.',
            'total_piutang.min'      => 'Total piutang minimal Rp 1.',
            'jatuh_tempo.required'   => 'Tanggal jatuh tempo wajib diisi.',
            'jatuh_tempo.after'      => 'Jatuh tempo harus setelah hari ini.',
        ]);

        DB::table('piutang')->insert([
            'id_konsumen'   => $request->id_konsumen,
            'no_faktur'     => $request->no_faktur,
            'total_piutang' => $request->total_piutang,
            'sisa_piutang'  => $request->total_piutang,
            'jatuh_tempo'   => $request->jatuh_tempo,
            'status'        => 'belum_bayar',
            'keterangan'    => $request->keterangan,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect()->route('piutang.index')->with('success', 'Data piutang berhasil ditambahkan.');
    }

    public function show($id)
    {
        $piutang = DB::table('piutang')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->select('piutang.*', 'konsumen.nama as nama_konsumen', 'konsumen.no_telp', 'konsumen.alamat', 'konsumen.email')
            ->where('piutang.id', $id)
            ->first();

        if (!$piutang) abort(404);

        $riwayatPembayaran = DB::table('pembayaran_piutang')
            ->where('id_piutang', $id)
            ->orderBy('tanggal_bayar', 'desc')
            ->get();

        return view('piutang.show', compact('piutang', 'riwayatPembayaran'));
    }

    public function edit($id)
    {
        $piutang = DB::table('piutang')->where('id', $id)->first();
        if (!$piutang) abort(404);

        if ($piutang->status === 'lunas') {
            return redirect()->route('piutang.index')->with('error', 'Piutang yang sudah lunas tidak dapat diedit.');
        }

        $konsumen = DB::table('konsumen')->orderBy('nama')->get();
        return view('piutang.edit', compact('piutang', 'konsumen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jatuh_tempo' => 'required|date',
            'keterangan'  => 'nullable|string|max:255',
        ]);

        DB::table('piutang')->where('id', $id)->update([
            'jatuh_tempo' => $request->jatuh_tempo,
            'keterangan'  => $request->keterangan,
            'updated_at'  => now(),
        ]);

        return redirect()->route('piutang.index')->with('success', 'Data piutang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $cekPembayaran = DB::table('pembayaran_piutang')->where('id_piutang', $id)->count();
        if ($cekPembayaran > 0) {
            return redirect()->route('piutang.index')->with('error', 'Piutang tidak dapat dihapus karena sudah memiliki riwayat pembayaran.');
        }

        DB::table('piutang')->where('id', $id)->delete();
        return redirect()->route('piutang.index')->with('success', 'Data piutang berhasil dihapus.');
    }
}
