<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total piutang aktif (belum lunas)
        $totalPiutangAktif = DB::table('piutang')
            ->where('status', '!=', 'lunas')
            ->sum('sisa_piutang');

        $jumlahFakturAktif = DB::table('piutang')
            ->where('status', '!=', 'lunas')
            ->count();

        // Jatuh tempo (dalam 7 hari ke depan atau sudah lewat)
        $jatuhTempo = DB::table('piutang')
            ->where('status', '!=', 'lunas')
            ->where('jatuh_tempo', '<=', now()->addDays(7))
            ->sum('sisa_piutang');

        $jumlahFakturJatuhTempo = DB::table('piutang')
            ->where('status', '!=', 'lunas')
            ->where('jatuh_tempo', '<=', now()->addDays(7))
            ->count();

        // Total pembayaran bulan ini
        $totalPembayaranBulanIni = DB::table('pembayaran_piutang')
            ->whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah_bayar');

        // Total pembayaran bulan lalu
        $totalPembayaranBulanLalu = DB::table('pembayaran_piutang')
            ->whereMonth('tanggal_bayar', now()->subMonth()->month)
            ->whereYear('tanggal_bayar', now()->subMonth()->year)
            ->sum('jumlah_bayar');

        $persenPembayaran = $totalPembayaranBulanLalu > 0
            ? round((($totalPembayaranBulanIni - $totalPembayaranBulanLalu) / $totalPembayaranBulanLalu) * 100, 1)
            : 0;

        // Jumlah pelanggan berutang
        $jumlahPelangganBerutang = DB::table('piutang')
            ->where('status', '!=', 'lunas')
            ->distinct('id_konsumen')
            ->count('id_konsumen');

        // Pelanggan baru bulan ini
        $pelangganBaru = DB::table('konsumen')
            ->whereMonth('created_at', now()->month)
            ->count();

        // Tagihan jatuh tempo list
        $tagihanJatuhTempo = DB::table('piutang')
            ->join('konsumen', 'piutang.id_konsumen', '=', 'konsumen.id')
            ->where('piutang.status', '!=', 'lunas')
            ->where('piutang.jatuh_tempo', '<=', now()->addDays(7))
            ->select(
                'piutang.id',
                'konsumen.nama as nama_konsumen',
                'piutang.jatuh_tempo',
                'piutang.sisa_piutang',
                'piutang.status'
            )
            ->orderBy('piutang.jatuh_tempo', 'asc')
            ->limit(5)
            ->get();

        // Data grafik piutang bulanan (6 bulan terakhir)
        $grafikPiutang = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $total = DB::table('piutang')
                ->whereMonth('created_at', $bulan->month)
                ->whereYear('created_at', $bulan->year)
                ->sum('total_piutang');
            $grafikPiutang[] = [
                'bulan' => $bulan->format('M'),
                'total' => $total
            ];
        }

        return view('dashboard.index', compact(
            'totalPiutangAktif',
            'jumlahFakturAktif',
            'jatuhTempo',
            'jumlahFakturJatuhTempo',
            'totalPembayaranBulanIni',
            'persenPembayaran',
            'jumlahPelangganBerutang',
            'pelangganBaru',
            'tagihanJatuhTempo',
            'grafikPiutang'
        ));
    }
}
