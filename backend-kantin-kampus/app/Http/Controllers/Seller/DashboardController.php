<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Traits\ApiResponse;
use Carbon\Carbon;

class DashboardController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $today = Carbon::today();
        
        $totalPesananHariIni = Order::whereDate('created_at', $today)->count();
        $pesananPending = Order::where('status', 'pending')->count();
        $pesananDiproses = Order::where('status', 'diproses')->count();
        $pesananSelesai = Order::where('status', 'selesai')->count();
        
        $totalPendapatanHariIni = Order::whereDate('created_at', $today)
            ->where('status', 'selesai')
            ->sum('total_harga');

        $chartData = Order::select(\Illuminate\Support\Facades\DB::raw('DATE(created_at) as date'), \Illuminate\Support\Facades\DB::raw('COUNT(id) as total_pesanan'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return $this->successResponse([
            'total_pesanan_hari_ini' => $totalPesananHariIni,
            'pesanan_pending' => $pesananPending,
            'pesanan_diproses' => $pesananDiproses,
            'pesanan_selesai' => $pesananSelesai,
            'total_pendapatan_hari_ini' => $totalPendapatanHariIni,
            'chart_data' => $chartData,
        ], 'Berhasil mengambil data dashboard');
    }
}
