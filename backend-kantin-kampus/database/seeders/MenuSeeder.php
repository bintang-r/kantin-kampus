<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            ['nama_menu' => 'Nasi Goreng Spesial', 'deskripsi' => 'Nasi goreng autentik dengan telur mata sapi, suwiran ayam, dan kerupuk renyah.', 'harga' => 15000, 'gambar' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['nama_menu' => 'Mie Goreng Seafood', 'deskripsi' => 'Mie goreng kenyal dengan bumbu rempah pilihan, udang, dan sayuran segar.', 'harga' => 18000, 'gambar' => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['nama_menu' => 'Ayam Geprek Sambal Korek', 'deskripsi' => 'Ayam krispi digeprek hancur dengan sambal korek pedas nampol.', 'harga' => 18000, 'gambar' => 'https://images.unsplash.com/photo-1626074353765-517a681e40be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['nama_menu' => 'Bakso Urat Kuah Tulang', 'deskripsi' => 'Bakso sapi urat asli dengan kuah kaldu tulang sapi yang gurih nikmat.', 'harga' => 15000, 'gambar' => 'https://images.unsplash.com/photo-1596797038530-2c107229654b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['nama_menu' => 'Soto Ayam Lamongan', 'deskripsi' => 'Soto ayam khas Lamongan dengan kuah kuning segar, telur rebus, dan koya krispi.', 'harga' => 14000, 'gambar' => 'https://images.unsplash.com/photo-1548943487-a2e4e43b4859?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['nama_menu' => 'Ayam Bakar Taliwang', 'deskripsi' => 'Ayam bakar dengan bumbu khas Taliwang yang pedas, manis, dan berempah.', 'harga' => 20000, 'gambar' => 'https://images.unsplash.com/photo-1598514982205-f36b96d1e8d4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['nama_menu' => 'Es Teh Manis Premium', 'deskripsi' => 'Es teh dari daun teh pilihan dengan manis gula asli yang melegakan dahaga.', 'harga' => 4000, 'gambar' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['nama_menu' => 'Es Jeruk Nipis Peras', 'deskripsi' => 'Es perasan jeruk segar kaya vitamin C penambah semangat hari-hari.', 'harga' => 6000, 'gambar' => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['nama_menu' => 'Jus Alpukat Cokelat', 'deskripsi' => 'Jus alpukat mentega super kental dipadukan dengan lelehan susu cokelat.', 'harga' => 12000, 'gambar' => 'https://images.unsplash.com/photo-1602490802778-d510619a933f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['nama_menu' => 'Kopi Susu Gula Aren', 'deskripsi' => 'Kopi espresso dengan campuran susu segar dan gula aren asli yang pas legitnya.', 'harga' => 10000, 'gambar' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
