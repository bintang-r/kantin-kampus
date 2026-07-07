<template>
    <div v-if="order" class="max-w-4xl">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-800">Detail Pesanan #{{ order.id }}</h2>
                <p class="text-slate-500 mt-1">Dibuat pada {{ new Date(order.created_at).toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) }}</p>
            </div>
            <router-link to="/seller/orders" 
                       class="px-4 py-2 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:text-indigo-600 rounded-xl font-medium transition-colors flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </router-link>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:col-span-2">
                <h3 class="text-xl font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">Daftar Menu</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-sm font-semibold text-slate-500 border-b border-slate-100">
                                <th class="pb-3 px-2">Menu</th>
                                <th class="pb-3 px-2 text-center">Jumlah</th>
                                <th class="pb-3 px-2 text-right">Harga</th>
                                <th class="pb-3 px-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="detail in order.order_details" :key="detail.id" class="text-slate-700">
                                <td class="py-4 px-2 font-medium">{{ detail.menu.nama_menu }}</td>
                                <td class="py-4 px-2 text-center">{{ detail.jumlah }}</td>
                                <td class="py-4 px-2 text-right">Rp {{ detail.harga }}</td>
                                <td class="py-4 px-2 text-right font-semibold">Rp {{ detail.subtotal }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="pt-6 px-2 text-right text-slate-600 font-bold">Total Pembayaran:</th>
                                <th class="pt-6 px-2 text-right text-2xl font-extrabold text-emerald-500">Rp {{ order.total_harga }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <div class="space-y-6">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-3">Informasi Pemesan</h3>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-600 font-bold text-xl">
                            {{ order.nama_pemesan.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-lg">{{ order.nama_pemesan }}</p>
                            <p class="text-sm text-slate-500">Pelanggan</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-3">Status Pesanan</h3>
                    <div class="mb-2">
                        <span class="inline-flex px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wider"
                              :class="{
                                  'bg-amber-100 text-amber-700': order.status === 'pending',
                                  'bg-blue-100 text-blue-700': order.status === 'diproses',
                                  'bg-emerald-100 text-emerald-700': order.status === 'selesai'
                              }">
                            {{ order.status }}
                        </span>
                    </div>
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

const route = useRoute();
const order = ref(null);

onMounted(async () => {
    try {
        const response = await api.get(`/seller/orders/${route.params.id}`);
        order.value = response.data.data;
    } catch (error) {
        console.error(error);
    }
});
</script>
