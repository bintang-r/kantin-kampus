<template>
    <div>
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-slate-800">Daftar Pesanan</h2>
            <p class="text-slate-500 mt-1">Kelola seluruh pesanan pelanggan</p>
        </div>
        
        <div v-if="isLoading" class="min-h-[50vh] flex justify-center items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-indigo-200 border-t-indigo-600"></div>
        </div>

        <div v-else class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-sm font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Nama Pemesan</th>
                            <th class="px-6 py-4">Total Harga</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="order in orders" :key="order.id" class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-800">#{{ order.id }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-700">{{ order.nama_pemesan }}</td>
                            <td class="px-6 py-4 text-emerald-600 font-bold">Rp {{ order.total_harga }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider"
                                      :class="{
                                          'bg-amber-100 text-amber-700': order.status === 'pending',
                                          'bg-blue-100 text-blue-700': order.status === 'diproses',
                                          'bg-emerald-100 text-emerald-700': order.status === 'selesai'
                                      }">
                                    {{ order.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ new Date(order.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) }}
                            </td>
                            <td class="px-6 py-4 flex items-center gap-3">
                                <router-link :to="'/seller/orders/' + order.id" 
                                           class="px-3 py-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-lg text-sm font-semibold transition-colors">
                                    Detail
                                </router-link>
                                
                                <select class="appearance-none px-3 py-1.5 bg-slate-50 border border-slate-200 text-slate-700 rounded-lg text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer hover:border-indigo-300 transition-colors" 
                                        :value="order.status" 
                                        @change="updateStatus(order.id, $event.target.value)">
                                    <option value="pending">Pending</option>
                                    <option value="diproses">Diproses</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </td>
                        </tr>
                        <tr v-if="orders.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../../services/api';
import Swal from 'sweetalert2';

const orders = ref([]);
const isLoading = ref(true);

const fetchOrders = async () => {
    try {
        const response = await api.get('/seller/orders');
        orders.value = response.data.data;
    } catch (error) {
        console.error(error);
    } finally {
        isLoading.value = false;
    }
};

const updateStatus = async (id, status) => {
    try {
        const response = await api.put(`/seller/orders/${id}/status`, { status });
        if (response.data.success) {
            Swal.fire({
                title: 'Berhasil',
                text: 'Status pesanan diperbarui',
                icon: 'success',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
            fetchOrders();
        }
    } catch (error) {
        Swal.fire('Error', 'Gagal memperbarui status', 'error');
    }
};

onMounted(fetchOrders);
</script>
