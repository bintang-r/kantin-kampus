<template>
    <div class="space-y-12">
        <!-- Hero Section -->
        <div class="relative bg-indigo-600 rounded-3xl overflow-hidden shadow-xl mt-4">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 mix-blend-multiply"></div>
            </div>
            <div class="relative px-6 py-16 sm:px-12 sm:py-24 text-center text-white">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight mb-4">
                    Kantin Kampus
                </h1>
                <p class="max-w-2xl mx-auto text-lg sm:text-xl text-indigo-100">
                    Pesan makanan favoritmu dengan mudah dan cepat tanpa harus antri panjang. Mulai jelajahi menu lezat kami sekarang.
                </p>
            </div>
        </div>

        <!-- Menu Grid -->
        <div>
            <h2 class="text-2xl font-bold text-slate-800 mb-6 flex items-center">
                <span class="bg-indigo-100 text-indigo-600 p-2 rounded-lg mr-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </span>
                Menu Pilihan
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div v-for="menu in menus" :key="menu.id" 
                     class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col border border-slate-100 group">
                    <div class="relative aspect-[4/3] overflow-hidden">
                        <img :src="menu.gambar" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500" :alt="menu.nama_menu">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="text-lg font-bold text-slate-800 mb-1 group-hover:text-indigo-600 transition-colors">{{ menu.nama_menu }}</h3>
                        <p class="text-xl font-extrabold text-emerald-500 mb-4">Rp {{ menu.harga }}</p>
                        
                        <div class="mt-auto grid grid-cols-2 gap-3">
                            <router-link :to="'/menu/' + menu.id" 
                                         class="flex items-center justify-center py-2 px-4 border-2 border-indigo-100 text-indigo-600 rounded-xl font-semibold hover:bg-indigo-50 transition-colors">
                                Detail
                            </router-link>
                            <button @click="addToCart(menu)" 
                                    class="flex items-center justify-center py-2 px-4 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all active:scale-95">
                                Tambah
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../../services/api';
import { useCartStore } from '../../stores/cart';
import Swal from 'sweetalert2';

const menus = ref([]);
const cartStore = useCartStore();

onMounted(async () => {
    try {
        const response = await api.get('/menus');
        menus.value = response.data.data;
    } catch (error) {
        console.error(error);
    }
});

const addToCart = (menu) => {
    cartStore.addToCart(menu);
    Swal.fire({
        title: 'Ditambahkan!',
        text: `${menu.nama_menu} masuk ke keranjang`,
        icon: 'success',
        timer: 1500,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
};
</script>
