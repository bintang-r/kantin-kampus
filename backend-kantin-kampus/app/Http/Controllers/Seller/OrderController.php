<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Traits\ApiResponse;

class OrderController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->get();
        return $this->successResponse($orders, 'Berhasil mengambil daftar pesanan');
    }

    public function show($id)
    {
        $order = Order::with('orderDetails.menu')->find($id);
        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan', 404);
        }
        return $this->successResponse($order, 'Berhasil mengambil detail pesanan');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai'
        ]);

        $order = Order::find($id);
        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan', 404);
        }

        $order->status = $request->status;
        $order->save();

        return $this->successResponse($order, 'Berhasil mengubah status pesanan');
    }
}
