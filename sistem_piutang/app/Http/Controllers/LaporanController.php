<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function piutang(Request $request)
    {
        $query = DB::table('piutang')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->select('piutang.*', 'konsumen.nama as nama_konsumen');

        if ($request->status) {
            $query->where('piutang.status', $request->status);
        }
        if ($request->dari) {
            $query->where('piutang.created_at', '>=', $request->dari);
        }
        if ($request->sampai) {
            $query->where('piutang.created_at', '<=', $request->sampai . ' 23:59:59');
        }

        $piutang = $query->orderBy('piutang.created_at', 'desc')->get();

        $totalPiutang    = $piutang->sum('total_piutang');
        $totalSisa       = $piutang->sum('sisa_piutang');
        $totalTerbayar   = $totalPiutang - $totalSisa;

        return view('laporan.piutang', compact('piutang', 'totalPiutang', 'totalSisa', 'totalTerbayar'));
    }

    public function pembayaran(Request $request)
    {
        $query = DB::table('pembayaran_piutang')
            ->join('piutang', 'pembayaran_piutang.id_piutang', '=', 'piutang.id')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->select('pembayaran_piutang.*', 'piutang.no_faktur', 'konsumen.nama as nama_konsumen');

        if ($request->dari) {
            $query->where('pembayaran_piutang.tanggal_bayar', '>=', $request->dari);
        }
        if ($request->sampai) {
            $query->where('pembayaran_piutang.tanggal_bayar', '<=', $request->sampai);
        }

        $pembayaran = $query->orderBy('pembayaran_piutang.tanggal_bayar', 'desc')->get();
        $totalPembayaran = $pembayaran->sum('jumlah_bayar');

        return view('laporan.pembayaran', compact('pembayaran', 'totalPembayaran'));
    }

    public function jatuhTempo(Request $request)
    {
        $query = DB::table('piutang')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->where('piutang.status', '!=', 'lunas')
            ->select(
                'piutang.*',
                'konsumen.nama as nama_konsumen',
                'konsumen.no_telp',
                DB::raw('DATEDIFF(piutang.jatuh_tempo, CURDATE()) as sisa_hari')
            );

        if ($request->filter === 'terlambat') {
            $query->where('piutang.jatuh_tempo', '<', now());
        } elseif ($request->filter === 'hari_ini') {
            $query->whereDate('piutang.jatuh_tempo', today());
        } elseif ($request->filter === '7_hari') {
            $query->whereBetween('piutang.jatuh_tempo', [now(), now()->addDays(7)]);
        }

        $piutang = $query->orderBy('piutang.jatuh_tempo', 'asc')->get();
        $totalSisa = $piutang->sum('sisa_piutang');

        return view('laporan.jatuh_tempo', compact('piutang', 'totalSisa'));
    }

    public function exportPiutang(Request $request)
    {
        // Export sebagai CSV sederhana
        $piutang = DB::table('piutang')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->select('piutang.*', 'konsumen.nama as nama_konsumen')
            ->orderBy('piutang.created_at', 'desc')
            ->get();

        $filename = 'laporan_piutang_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($piutang) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'No Faktur', 'Nama Konsumen', 'Total Piutang', 'Sisa Piutang', 'Jatuh Tempo', 'Status']);
            foreach ($piutang as $i => $row) {
                fputcsv($file, [
                    $i + 1,
                    $row->no_faktur,
                    $row->nama_konsumen,
                    $row->total_piutang,
                    $row->sisa_piutang,
                    $row->jatuh_tempo,
                    $row->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
