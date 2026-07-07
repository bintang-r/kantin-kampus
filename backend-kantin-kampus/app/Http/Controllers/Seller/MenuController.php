<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $menus = Menu::orderBy('created_at', 'desc')->get();
        return $this->successResponse($menus, 'Berhasil mengambil data menu');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', $validator->errors(), 422);
        }

        $menu = new Menu();
        $menu->nama_menu = $request->nama_menu;
        $menu->deskripsi = $request->deskripsi;
        $menu->harga = $request->harga;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/menus'), $filename);
            $menu->gambar = '/storage/menus/' . $filename;
        }

        $menu->save();

        return $this->successResponse($menu, 'Menu berhasil ditambahkan', 201);
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return $this->errorResponse('Menu tidak ditemukan', null, 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', $validator->errors(), 422);
        }

        $menu->nama_menu = $request->nama_menu;
        $menu->deskripsi = $request->deskripsi;
        $menu->harga = $request->harga;

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($menu->gambar) {
                $oldImagePath = public_path($menu->gambar);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/menus'), $filename);
            $menu->gambar = '/storage/menus/' . $filename;
        }

        $menu->save();

        return $this->successResponse($menu, 'Menu berhasil diperbarui');
    }

    public function destroy($id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return $this->errorResponse('Menu tidak ditemukan', null, 404);
        }

        // Delete image if exists
        if ($menu->gambar) {
            $oldImagePath = public_path($menu->gambar);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $menu->delete();

        return $this->successResponse(null, 'Menu berhasil dihapus');
    }
}
