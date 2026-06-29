<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KonsumenController extends Controller
{
    public function index()
    {
        $konsumen = DB::table('konsumen')
            ->leftJoin('piutang', function ($join) {
                $join->on('konsumen.id', '=', 'piutang.id_konsumen')
                    ->where('piutang.status', '!=', 'lunas');
            })
            ->select(
                'konsumen.*',
                DB::raw('SUM(piutang.sisa_piutang) as total_piutang'),
                DB::raw('COUNT(piutang.id) as jumlah_faktur')
            )
            ->groupBy('konsumen.id', 'konsumen.nama', 'konsumen.no_telp', 'konsumen.alamat', 'konsumen.email', 'konsumen.created_at', 'konsumen.updated_at')
            ->orderBy('konsumen.nama')
            ->paginate(10);

        return view('konsumen.index', compact('konsumen'));
    }

    public function create()
    {
        return view('konsumen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
            'alamat'  => 'required|string',
            'email'   => 'nullable|email|max:100',
        ], [
            'nama.required'    => 'Nama konsumen wajib diisi.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'alamat.required'  => 'Alamat wajib diisi.',
        ]);

        DB::table('konsumen')->insert([
            'nama'       => $request->nama,
            'no_telp'    => $request->no_telp,
            'alamat'     => $request->alamat,
            'email'      => $request->email,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('konsumen.index')->with('success', 'Konsumen berhasil ditambahkan.');
    }

    public function show($id)
    {
        $konsumen = DB::table('konsumen')->where('id', $id)->first();
        if (!$konsumen) abort(404);

        $piutangList = DB::table('piutang')
            ->where('id_konsumen', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPiutang = DB::table('piutang')
            ->where('id_konsumen', $id)
            ->where('status', '!=', 'lunas')
            ->sum('sisa_piutang');

        return view('konsumen.show', compact('konsumen', 'piutangList', 'totalPiutang'));
    }

    public function edit($id)
    {
        $konsumen = DB::table('konsumen')->where('id', $id)->first();
        if (!$konsumen) abort(404);
        return view('konsumen.edit', compact('konsumen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
            'alamat'  => 'required|string',
            'email'   => 'nullable|email|max:100',
        ]);

        DB::table('konsumen')->where('id', $id)->update([
            'nama'       => $request->nama,
            'no_telp'    => $request->no_telp,
            'alamat'     => $request->alamat,
            'email'      => $request->email,
            'updated_at' => now(),
        ]);

        return redirect()->route('konsumen.index')->with('success', 'Data konsumen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $cekPiutang = DB::table('piutang')->where('id_konsumen', $id)->count();
        if ($cekPiutang > 0) {
            return redirect()->route('konsumen.index')->with('error', 'Konsumen tidak dapat dihapus karena memiliki data piutang.');
        }

        DB::table('konsumen')->where('id', $id)->delete();
        return redirect()->route('konsumen.index')->with('success', 'Konsumen berhasil dihapus.');
    }
}
