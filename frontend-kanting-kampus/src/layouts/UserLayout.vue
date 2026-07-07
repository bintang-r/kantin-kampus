<template>
    <div class="min-h-screen bg-slate-50 font-sans">
        <!-- Modern Navbar with Glassmorphism -->
        <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <router-link class="flex-shrink-0 flex items-center text-2xl font-bold text-indigo-600 hover:text-indigo-700 transition-colors" to="/">
                            🍔 KantinKampus
                        </router-link>
                    </div>
                    <div class="hidden sm:flex sm:items-center sm:space-x-8">
                        <router-link 
                            to="/" 
                            class="text-slate-600 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                            active-class="text-indigo-600 font-semibold bg-indigo-50">
                            Beranda
                        </router-link>
                        <router-link 
                            to="/cart" 
                            class="relative text-slate-600 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                            active-class="text-indigo-600 font-semibold bg-indigo-50">
                            Keranjang 
                            <span v-if="cartStore.totalItems > 0" class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-rose-500 rounded-full">
                                {{ cartStore.totalItems }}
                            </span>
                        </router-link>
                        <router-link 
                            to="/history" 
                            class="text-slate-600 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                            active-class="text-indigo-600 font-semibold bg-indigo-50">
                            Riwayat Pesanan
                        </router-link>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Main Content Wrapper -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <router-view></router-view>
        </main>
    </div>
</template>

<script setup>
import { useCartStore } from '../stores/cart';
const cartStore = useCartStore();
</script>
