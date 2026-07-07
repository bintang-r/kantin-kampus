<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Traits\ApiResponse;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = Order::with('orderDetails.menu');
        
        if ($request->has('nama_pemesan') && !empty($request->nama_pemesan)) {
            $query->where('nama_pemesan', 'like', '%' . $request->nama_pemesan . '%');
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        return $this->successResponse($orders, 'Berhasil mengambil riwayat pesanan');
    }

    public function show($id)
    {
        $order = Order::with('orderDetails.menu')->find($id);
        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan', 404);
        }
        return $this->successResponse($order, 'Berhasil mengambil detail pesanan');
    }

    public function store(StoreOrderRequest $request)
    {
        DB::beginTransaction();
        try {
            $totalHarga = 0;
            $items = $request->items;

            foreach ($items as $item) {
                $totalHarga += $item['subtotal'];
            }

            $order = Order::create([
                'nama_pemesan' => $request->nama_pemesan,
                'total_harga' => $totalHarga,
                'status' => 'pending'
            ]);

            foreach ($items as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['subtotal']
                ]);
            }

            DB::commit();
            return $this->successResponse($order->load('orderDetails.menu'), 'Berhasil membuat pesanan', 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Gagal membuat pesanan: ' . $e->getMessage(), 500);
        }
    }
}
