<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Traits\ApiResponse;

class MenuController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $menus = Menu::all();
        return $this->successResponse($menus, 'Berhasil mengambil daftar menu');
    }

    public function show($id)
    {
        $menu = Menu::find($id);
        if (!$menu) {
            return $this->errorResponse('Menu tidak ditemukan', 404);
        }
        return $this->successResponse($menu, 'Berhasil mengambil detail menu');
    }
}
