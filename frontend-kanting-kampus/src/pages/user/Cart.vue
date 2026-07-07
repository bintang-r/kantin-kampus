<template>
    <div class="max-w-5xl mx-auto">
        <h2 class="text-3xl font-extrabold text-slate-800 mb-8">Keranjang Belanja</h2>
        
        <div v-if="cartStore.items.length > 0" class="lg:flex lg:gap-8">
            <!-- Cart Items -->
            <div class="lg:w-2/3 mb-8 lg:mb-0">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <ul class="divide-y divide-slate-100">
                        <li v-for="item in cartStore.items" :key="item.menu_id" class="p-6 flex flex-col sm:flex-row items-center gap-6">
                            <div class="w-24 h-24 flex-shrink-0 bg-slate-100 rounded-xl overflow-hidden">
                                <img :src="item.gambar" :alt="item.nama_menu" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 text-center sm:text-left">
                                <h3 class="text-lg font-bold text-slate-800">{{ item.nama_menu }}</h3>
                                <p class="text-emerald-500 font-semibold mt-1">Rp {{ item.harga }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center bg-slate-50 rounded-lg border border-slate-200">
                                    <button @click="cartStore.decrementItem(item.menu_id)" class="px-3 py-1 text-slate-500 hover:text-indigo-600 font-bold text-xl transition-colors">-</button>
                                    <span class="w-8 text-center font-semibold text-slate-800">{{ item.jumlah }}</span>
                                    <button @click="cartStore.incrementItem(item.menu_id)" class="px-3 py-1 text-slate-500 hover:text-indigo-600 font-bold text-xl transition-colors">+</button>
                                </div>
                                <div class="w-24 text-right hidden sm:block">
                                    <p class="font-bold text-slate-800">Rp {{ item.subtotal }}</p>
                                </div>
                                <button @click="cartStore.removeItem(item.menu_id)" class="p-2 text-rose-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Ringkasan Pesanan</h3>
                    
                    <div class="flex justify-between items-center mb-4 text-slate-600">
                        <span>Total Item</span>
                        <span class="font-semibold">{{ cartStore.totalItems }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-6 text-slate-600 pb-6 border-b border-slate-100">
                        <span>Subtotal</span>
                        <span class="font-semibold">Rp {{ cartStore.totalPrice }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-8">
                        <span class="text-lg font-bold text-slate-800">Total Harga</span>
                        <span class="text-2xl font-extrabold text-emerald-500">Rp {{ cartStore.totalPrice }}</span>
                    </div>

                    <form @submit.prevent="checkout">
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Nama Pemesan</label>
                            <input type="text" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow outline-none" 
                                   v-model="namaPemesan" placeholder="Masukkan nama Anda..." required>
                        </div>
                        <button type="submit" 
                                :disabled="isSubmitting"
                                class="w-full flex justify-center items-center py-4 px-4 bg-indigo-600 text-white rounded-xl font-bold text-lg hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all active:scale-95 disabled:opacity-70 disabled:cursor-not-allowed">
                            <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Checkout Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Empty Cart -->
        <div v-else class="bg-white rounded-3xl shadow-sm border border-slate-100 p-12 text-center">
            <div class="w-24 h-24 mx-auto bg-slate-50 rounded-full flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 mb-2">Keranjang Anda Kosong</h3>
            <p class="text-slate-500 mb-8">Sepertinya Anda belum menambahkan menu apapun.</p>
            <router-link to="/" class="inline-flex items-center justify-center py-3 px-8 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition-colors">
                Mulai Pesan
            </router-link>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useCartStore } from '../../stores/cart';
import api from '../../services/api';
import Swal from 'sweetalert2';
import { useRouter } from 'vue-router';

const cartStore = useCartStore();
const namaPemesan = ref('');
const isSubmitting = ref(false);
const router = useRouter();

const checkout = async () => {
    if (!namaPemesan.value) return;
    
    isSubmitting.value = true;
    try {
        const response = await api.post('/orders', {
            nama_pemesan: namaPemesan.value,
            items: cartStore.items
        });
        
        if (response.data.success) {
            cartStore.clearCart();
            await Swal.fire({
                title: 'Pesanan Berhasil!',
                text: 'Pesanan Anda sedang diproses.',
                icon: 'success',
                confirmButtonColor: '#4f46e5'
            });
            router.push('/history?nama_pemesan=' + encodeURIComponent(namaPemesan.value));
        }
    } catch (error) {
        Swal.fire({
            title: 'Error',
            text: 'Gagal membuat pesanan. Silakan coba lagi.',
            icon: 'error',
            confirmButtonColor: '#4f46e5'
        });
    } finally {
        isSubmitting.value = false;
    }
};
</script>
