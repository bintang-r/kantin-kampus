<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProfitController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;

        $pendapatanHariIni = Order::whereDate('created_at', $today)
            ->where('status', 'selesai')
            ->sum('total_harga');

        $pendapatanBulanIni = Order::whereMonth('created_at', $thisMonth)
            ->whereYear('created_at', $thisYear)
            ->where('status', 'selesai')
            ->sum('total_harga');

        $totalPendapatan = Order::where('status', 'selesai')
            ->sum('total_harga');

        $jumlahPesananSelesai = Order::where('status', 'selesai')->count();

        $chartData = Order::select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_harga) as total'))
            ->where('status', 'selesai')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $transaksiHariIni = Order::whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->successResponse([
            'pendapatan_hari_ini' => $pendapatanHariIni,
            'pendapatan_bulan_ini' => $pendapatanBulanIni,
            'total_pendapatan' => $totalPendapatan,
            'jumlah_pesanan_selesai' => $jumlahPesananSelesai,
            'chart_data' => $chartData,
            'transaksi_hari_ini' => $transaksiHariIni
        ], 'Berhasil mengambil data transaksi dan keuntungan');
    }
}
