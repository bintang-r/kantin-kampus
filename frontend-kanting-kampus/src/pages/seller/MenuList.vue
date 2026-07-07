<template>
    <div>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-800">Daftar Menu</h2>
                <p class="text-slate-500 mt-1">Kelola hidangan dan harga untuk pelanggan</p>
            </div>
            <button @click="openCreateModal" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl font-medium shadow-lg shadow-indigo-600/30 hover:bg-indigo-700 hover:-translate-y-0.5 transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Menu
            </button>
        </div>
        
        <div v-if="isLoading" class="min-h-[50vh] flex justify-center items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-indigo-200 border-t-indigo-600"></div>
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <!-- Menu Card -->
            <div v-for="menu in menus" :key="menu.id" class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden group hover:shadow-md transition-all">
                <div class="h-48 overflow-hidden relative">
                    <img :src="getAssetUrl(menu.gambar)" :alt="menu.nama_menu" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" @error="handleImageError">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 flex justify-between items-end">
                        <span class="text-white font-bold bg-indigo-600 px-3 py-1 rounded-full text-sm shadow-sm">
                            Rp {{ menu.harga }}
                        </span>
                    </div>
                </div>
                <div class="p-5">
                    <h4 class="font-bold text-slate-800 text-lg mb-1 truncate">{{ menu.nama_menu }}</h4>
                    <p class="text-slate-500 text-sm line-clamp-2 h-10 mb-4">{{ menu.deskripsi || 'Tidak ada deskripsi' }}</p>
                    
                    <div class="flex gap-2">
                        <button @click="openEditModal(menu)" class="flex-1 py-2 bg-indigo-50 text-indigo-600 rounded-lg text-sm font-semibold hover:bg-indigo-100 transition-colors">
                            Edit
                        </button>
                        <button @click="deleteMenu(menu.id)" class="px-3 py-2 bg-rose-50 text-rose-600 rounded-lg text-sm hover:bg-rose-100 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="menus.length === 0" class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-100 border-dashed">
                <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <h3 class="text-xl font-bold text-slate-700 mb-2">Belum Ada Menu</h3>
                <p class="text-slate-500 mb-6">Mulai tambahkan hidangan untuk dijual ke pelanggan.</p>
                <button @click="openCreateModal" class="px-5 py-2 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Menu Pertama
                </button>
            </div>
        </div>

        <!-- Modal Form -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="closeModal"></div>
            
            <div class="bg-white rounded-3xl shadow-xl w-full max-w-lg overflow-hidden relative z-10 transform transition-all flex flex-col max-h-[90vh]">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center shrink-0">
                    <h3 class="text-xl font-bold text-slate-800">{{ isEditing ? 'Edit Menu' : 'Tambah Menu Baru' }}</h3>
                    <button @click="closeModal" class="text-slate-400 hover:text-slate-600 p-2 rounded-full hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form @submit.prevent="submitForm" class="flex-1 overflow-y-auto p-6 space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Menu *</label>
                        <input type="text" v-model="form.nama_menu" required
                               class="w-full bg-slate-50 border border-slate-200 text-slate-800 px-4 py-2.5 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all"
                               placeholder="Contoh: Nasi Goreng Spesial">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga (Rp) *</label>
                        <input type="number" v-model="form.harga" required min="0"
                               class="w-full bg-slate-50 border border-slate-200 text-slate-800 px-4 py-2.5 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all"
                               placeholder="15000">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                        <textarea v-model="form.deskripsi" rows="3"
                                  class="w-full bg-slate-50 border border-slate-200 text-slate-800 px-4 py-2.5 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all resize-none"
                                  placeholder="Deskripsikan makanan secara singkat..."></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Gambar {{ !isEditing ? '*' : '(Opsional)' }}</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-xl hover:bg-slate-50 transition-colors"
                             :class="{'border-indigo-500 bg-indigo-50/50': imagePreview}">
                            <div class="space-y-2 text-center" v-if="!imagePreview">
                                <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="text-sm text-slate-600">
                                    <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500 px-1">
                                        <span>Unggah foto</span>
                                        <input id="file-upload" name="file-upload" type="file" class="sr-only" accept="image/*" @change="handleFileUpload" :required="!isEditing">
                                    </label>
                                </div>
                                <p class="text-xs text-slate-500">PNG, JPG up to 2MB</p>
                            </div>
                            <div v-else class="relative w-full">
                                <img :src="imagePreview" class="h-40 mx-auto rounded-lg object-contain" />
                                <button type="button" @click="clearImage" class="absolute top-0 right-0 -mt-2 -mr-2 bg-rose-500 text-white rounded-full p-1 shadow hover:bg-rose-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </div>
                        <p v-if="isEditing && !imagePreview" class="text-xs text-slate-500 mt-2">*Biarkan kosong jika tidak ingin mengubah gambar saat ini.</p>
                    </div>
                </form>
                
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end gap-3 shrink-0">
                    <button type="button" @click="closeModal" class="px-4 py-2 text-slate-600 font-medium hover:bg-slate-200 rounded-xl transition-colors">Batal</button>
                    <button type="button" @click="submitForm" :disabled="isSubmitting" class="px-6 py-2 bg-indigo-600 text-white font-medium hover:bg-indigo-700 rounded-xl transition-colors shadow-md shadow-indigo-600/20 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <span v-if="isSubmitting" class="animate-spin h-4 w-4 border-2 border-white border-t-transparent rounded-full"></span>
                        {{ isSubmitting ? 'Menyimpan...' : 'Simpan Menu' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../../services/api';
import Swal from 'sweetalert2';

const menus = ref([]);
const isLoading = ref(true);
const showModal = ref(false);
const isEditing = ref(false);
const isSubmitting = ref(false);

const form = ref({
    id: null,
    nama_menu: '',
    deskripsi: '',
    harga: '',
    gambar: null
});

const imagePreview = ref(null);

const BASE_URL = 'http://localhost:8000';

const getAssetUrl = (path) => {
    if (!path) return 'https://via.placeholder.com/300?text=No+Image';
    if (path.startsWith('http')) return path;
    return `${BASE_URL}${path}`;
};

const handleImageError = (e) => {
    e.target.src = 'https://via.placeholder.com/300?text=Image+Not+Found';
};

const fetchMenus = async () => {
    try {
        const response = await api.get('/seller/menus');
        menus.value = response.data.data;
    } catch (error) {
        console.error(error);
        Swal.fire('Error', 'Gagal memuat menu', 'error');
    } finally {
        isLoading.value = false;
    }
};

const openCreateModal = () => {
    isEditing.value = false;
    form.value = { id: null, nama_menu: '', deskripsi: '', harga: '', gambar: null };
    imagePreview.value = null;
    showModal.value = true;
};

const openEditModal = (menu) => {
    isEditing.value = true;
    form.value = { 
        id: menu.id, 
        nama_menu: menu.nama_menu, 
        deskripsi: menu.deskripsi, 
        harga: menu.harga,
        gambar: null // Don't bind existing string image, only new File objects
    };
    imagePreview.value = getAssetUrl(menu.gambar);
    showModal.value = true;
};

const closeModal = () => {
    if (isSubmitting.value) return;
    showModal.value = false;
    imagePreview.value = null;
};

const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.value.gambar = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const clearImage = () => {
    form.value.gambar = null;
    imagePreview.value = null;
    // We cannot easily clear the input[type="file"] value here without a ref, 
    // but the next file selection will overwrite it anyway.
};

const submitForm = async () => {
    if (!form.value.nama_menu || !form.value.harga) {
        Swal.fire('Error', 'Nama menu dan harga wajib diisi', 'warning');
        return;
    }
    
    if (!isEditing.value && !form.value.gambar) {
        Swal.fire('Error', 'Gambar wajib diunggah untuk menu baru', 'warning');
        return;
    }

    isSubmitting.value = true;
    const formData = new FormData();
    formData.append('nama_menu', form.value.nama_menu);
    formData.append('harga', form.value.harga);
    if (form.value.deskripsi) formData.append('deskripsi', form.value.deskripsi);
    if (form.value.gambar) formData.append('gambar', form.value.gambar);

    try {
        if (isEditing.value) {
            formData.append('_method', 'PUT'); // Laravel spoofing for PUT with FormData
            await api.post(`/seller/menus/${form.value.id}`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
            Swal.fire({ title: 'Berhasil', text: 'Menu diperbarui', icon: 'success', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
        } else {
            await api.post('/seller/menus', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
            Swal.fire({ title: 'Berhasil', text: 'Menu ditambahkan', icon: 'success', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
        }
        closeModal();
        fetchMenus();
    } catch (error) {
        console.error(error);
        Swal.fire('Error', error.response?.data?.message || 'Terjadi kesalahan saat menyimpan menu', 'error');
    } finally {
        isSubmitting.value = false;
    }
};

const deleteMenu = async (id) => {
    const result = await Swal.fire({
        title: 'Hapus Menu?',
        text: "Anda tidak akan bisa mengembalikannya!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    });

    if (result.isConfirmed) {
        try {
            await api.delete(`/seller/menus/${id}`);
            Swal.fire('Dihapus!', 'Menu berhasil dihapus.', 'success');
            fetchMenus();
        } catch (error) {
            Swal.fire('Error', 'Gagal menghapus menu', 'error');
        }
    }
};

onMounted(fetchMenus);
</script>
