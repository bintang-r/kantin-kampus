<template>
    <div v-if="menu" class="max-w-4xl mx-auto">
        <div class="mb-6">
            <router-link to="/" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Menu
            </router-link>
        </div>
        
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/2 relative">
                    <div class="aspect-square md:aspect-auto md:h-full">
                        <img :src="menu.gambar" class="object-cover w-full h-full" :alt="menu.nama_menu">
                    </div>
                </div>
                <div class="md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 mb-2">{{ menu.nama_menu }}</h2>
                    <p class="text-3xl font-bold text-emerald-500 mb-6">Rp {{ menu.harga }}</p>
                    
                    <div class="prose prose-slate mb-8">
                        <h4 class="text-lg font-semibold text-slate-800 mb-2">Deskripsi</h4>
                        <p class="text-slate-600 leading-relaxed">{{ menu.deskripsi }}</p>
                    </div>
                    
                    <button @click="addToCart" 
                            class="w-full flex items-center justify-center py-4 px-8 bg-indigo-600 text-white rounded-xl font-bold text-lg hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-500/30 transition-all active:scale-95">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div v-else class="min-h-[50vh] flex justify-center items-center">
        <div class="animate-spin rounded-full h-12 w-12 border-4 border-indigo-200 border-t-indigo-600"></div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import api from '../../services/api';
import { useCartStore } from '../../stores/cart';
import Swal from 'sweetalert2';

const route = useRoute();
const menu = ref(null);
const cartStore = useCartStore();

onMounted(async () => {
    try {
        const response = await api.get(`/menus/${route.params.id}`);
        menu.value = response.data.data;
    } catch (error) {
        console.error(error);
    }
});

const addToCart = () => {
    cartStore.addToCart(menu.value);
    Swal.fire({
        title: 'Berhasil!',
        text: 'Menu ditambahkan ke keranjang',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
};
</script>
