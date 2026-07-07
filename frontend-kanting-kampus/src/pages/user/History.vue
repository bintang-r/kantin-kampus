<template>
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-extrabold text-slate-800 mb-8">Riwayat Pesanan</h2>
        
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 mb-8">
            <form @submit.prevent="searchHistory" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" 
                           class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow outline-none" 
                           v-model="searchQuery" 
                           placeholder="Cari berdasarkan nama pemesan..." 
                           required>
                </div>
                <button type="submit" 
                        :disabled="isLoading"
                        class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition-colors disabled:opacity-70 flex items-center justify-center min-w-[120px]">
                    <svg v-if="isLoading" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span v-else>Cari</span>
                </button>
            </form>
        </div>

        <div v-if="isLoading" class="min-h-[30vh] flex justify-center items-center">
            <div class="animate-spin rounded-full h-10 w-10 border-4 border-indigo-200 border-t-indigo-600"></div>
        </div>

        <div v-else-if="orders.length > 0" class="space-y-6">
            <div v-for="order in orders" :key="order.id" class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <!-- Order Header -->
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <span class="text-sm font-bold text-slate-500">Order #{{ order.id }}</span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider"
                                  :class="{
                                      'bg-amber-100 text-amber-700': order.status === 'pending',
                                      'bg-blue-100 text-blue-700': order.status === 'diproses',
                                      'bg-emerald-100 text-emerald-700': order.status === 'selesai'
                                  }">
                                {{ order.status }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">{{ order.nama_pemesan }}</h3>
                    </div>
                    <div class="text-right text-sm text-slate-500 font-medium">
                        {{ new Date(order.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) }}
                    </div>
                </div>
                
                <!-- Order Details -->
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-sm font-semibold text-slate-500 border-b border-slate-100">
                                    <th class="pb-3 px-4">Menu</th>
                                    <th class="pb-3 px-4 text-center">Jumlah</th>
                                    <th class="pb-3 px-4 text-right">Harga</th>
                                    <th class="pb-3 px-4 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="detail in order.order_details" :key="detail.id" class="border-b border-slate-50 last:border-0">
                                    <td class="py-3 px-4 font-medium text-slate-800">{{ detail.menu.nama_menu }}</td>
                                    <td class="py-3 px-4 text-center text-slate-600">{{ detail.jumlah }}</td>
                                    <td class="py-3 px-4 text-right text-slate-600">Rp {{ detail.harga }}</td>
                                    <td class="py-3 px-4 text-right font-semibold text-slate-800">Rp {{ detail.subtotal }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Order Footer -->
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center">
                    <span class="font-bold text-slate-600">Total Pembayaran</span>
                    <span class="text-xl font-extrabold text-emerald-500">Rp {{ order.total_harga }}</span>
                </div>
            </div>
        </div>
        
        <div v-else-if="hasSearched" class="bg-white rounded-3xl shadow-sm border border-slate-100 p-12 text-center">
            <div class="w-20 h-20 mx-auto bg-slate-50 rounded-full flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Pencarian Tidak Ditemukan</h3>
            <p class="text-slate-500">Tidak ada riwayat pesanan dengan nama pemesan tersebut.</p>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '../../services/api';

const route = useRoute();
const router = useRouter();
const searchQuery = ref(route.query.nama_pemesan || '');
const orders = ref([]);
const isLoading = ref(false);
const hasSearched = ref(false);

const searchHistory = async () => {
    if (!searchQuery.value) return;
    
    isLoading.value = true;
    hasSearched.value = true;
    
    // Update URL query string
    router.replace({ query: { nama_pemesan: searchQuery.value } });
    
    try {
        const response = await api.get(`/orders?nama_pemesan=${encodeURIComponent(searchQuery.value)}`);
        orders.value = response.data.data;
    } catch (error) {
        console.error(error);
    } finally {
        isLoading.value = false;
    }
};

onMounted(() => {
    if (searchQuery.value) {
        searchHistory();
    }
});
</script>
