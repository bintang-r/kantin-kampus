<template>
    <div class="min-h-screen bg-slate-100 font-sans flex">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden md:flex shadow-xl">
            <div class="h-16 flex items-center px-6 border-b border-slate-700 bg-slate-950">
                <span class="text-xl font-bold text-white tracking-wider">SELLER PANEL</span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <router-link 
                    to="/seller/dashboard" 
                    class="flex items-center px-4 py-3 rounded-lg transition-colors hover:bg-slate-800 hover:text-white"
                    active-class="bg-indigo-600 text-white font-medium shadow-md shadow-indigo-600/20">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </router-link>
                <router-link 
                    to="/seller/orders" 
                    class="flex items-center px-4 py-3 rounded-lg transition-colors hover:bg-slate-800 hover:text-white"
                    active-class="bg-indigo-600 text-white font-medium shadow-md shadow-indigo-600/20">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Pesanan
                </router-link>
                <router-link 
                    to="/seller/menus" 
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors mb-1" 
                    :class="[ route.path === '/seller/menus' ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-800' ]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    <span class="font-medium">Daftar Menu</span>
                </router-link>
                <router-link to="/seller/profit" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors mb-1" :class="[ route.path === '/seller/profit' ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-800' ]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-medium">Transaksi</span>
                </router-link>
            </nav>
            <div class="p-4 border-t border-slate-800">
                <button @click.prevent="logout" class="flex w-full items-center px-4 py-3 text-rose-400 rounded-lg transition-colors hover:bg-slate-800 hover:text-rose-300">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Mobile Header -->
            <header class="md:hidden bg-white shadow-sm h-16 flex items-center px-4 justify-between">
                <span class="text-lg font-bold text-slate-800">Seller Panel</span>
                <button class="text-slate-500 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </header>
            
            <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-slate-50/50">
                <router-view></router-view>
            </main>
        </div>
    </div>
</template>

<script setup>
import { useAuthStore } from '../stores/auth';
import { useRouter, useRoute } from 'vue-router';
import Swal from 'sweetalert2';

const authStore = useAuthStore();
const router = useRouter();
const route = useRoute();

const logout = async () => {
    await authStore.logout();
    Swal.fire({
        title: 'Logout Berhasil',
        text: 'Anda telah keluar',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
    router.push('/');
};
</script>
