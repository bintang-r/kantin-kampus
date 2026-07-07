<template>
    <div>
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-slate-800">Laporan Transaksi</h2>
            <p class="text-slate-500 mt-1">Daftar transaksi hari ini dan ringkasan pendapatan</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" v-if="profitData">
            <!-- Card 1 -->
            <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-3xl shadow-lg p-6 text-white relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <h6 class="text-indigo-100 font-medium mb-2 relative z-10">Pendapatan Hari Ini</h6>
                <h3 class="text-3xl font-bold relative z-10">Rp {{ profitData.pendapatan_hari_ini || 0 }}</h3>
            </div>
            
            <!-- Card 2 -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-3xl shadow-lg p-6 text-white relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <h6 class="text-blue-100 font-medium mb-2 relative z-10">Pendapatan Bulan Ini</h6>
                <h3 class="text-3xl font-bold relative z-10">Rp {{ profitData.pendapatan_bulan_ini || 0 }}</h3>
            </div>
            
            <!-- Card 3 -->
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-3xl shadow-lg p-6 text-white relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <h6 class="text-emerald-100 font-medium mb-2 relative z-10">Total Pendapatan</h6>
                <h3 class="text-3xl font-bold relative z-10">Rp {{ profitData.total_pendapatan || 0 }}</h3>
            </div>
            
            <!-- Card 4 -->
            <div class="bg-gradient-to-br from-slate-700 to-slate-900 rounded-3xl shadow-lg p-6 text-white relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <h6 class="text-slate-300 font-medium mb-2 relative z-10">Total Transaksi Selesai</h6>
                <h3 class="text-3xl font-bold relative z-10">{{ profitData.jumlah_pesanan_selesai || 0 }}</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" v-if="profitData">
            <!-- Transactions Table -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:p-8">
                <h5 class="text-xl font-bold text-slate-800 mb-6 flex justify-between items-center">
                    <span>Transaksi Hari Ini</span>
                    <span class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full">{{ profitData.transaksi_hari_ini?.length || 0 }} Pesanan</span>
                </h5>
                <div class="overflow-x-auto max-h-96 pr-2">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-sm font-semibold text-slate-500 border-b border-slate-100 sticky top-0 bg-white">
                                <th class="pb-3 px-2">Waktu</th>
                                <th class="pb-3 px-2">Pemesan</th>
                                <th class="pb-3 px-2">Status</th>
                                <th class="pb-3 px-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="trx in profitData.transaksi_hari_ini" :key="trx.id" class="text-slate-700 hover:bg-slate-50/50 transition-colors">
                                <td class="py-3 px-2 text-sm">{{ new Date(trx.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}</td>
                                <td class="py-3 px-2 font-medium">{{ trx.nama_pemesan }}</td>
                                <td class="py-3 px-2">
                                    <span class="px-2 py-1 rounded-full text-xs font-bold uppercase"
                                          :class="{
                                              'bg-amber-100 text-amber-700': trx.status === 'pending',
                                              'bg-blue-100 text-blue-700': trx.status === 'diproses',
                                              'bg-emerald-100 text-emerald-700': trx.status === 'selesai'
                                          }">
                                        {{ trx.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-2 text-right font-semibold text-emerald-600">Rp {{ trx.total_harga }}</td>
                            </tr>
                            <tr v-if="!profitData.transaksi_hari_ini || profitData.transaksi_hari_ini.length === 0">
                                <td colspan="4" class="py-8 text-center text-slate-500">Belum ada transaksi hari ini.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Chart -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:p-8" v-if="chartDataReady">
                <h5 class="text-xl font-bold text-slate-800 mb-6">Grafik Pendapatan 7 Hari Terakhir</h5>
                <div class="h-80 w-full">
                    <Bar :data="chartConfig" :options="chartOptions" />
                </div>
            </div>
        </div>
        
        <div v-if="!profitData" class="min-h-[50vh] flex justify-center items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-indigo-200 border-t-indigo-600"></div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../../services/api';
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale
} from 'chart.js';
import { Bar } from 'vue-chartjs';

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend);

const profitData = ref(null);
const chartDataReady = ref(false);

const chartConfig = ref({
    labels: [],
    datasets: [
        {
            label: 'Pendapatan (Rp)',
            backgroundColor: '#4f46e5',
            borderRadius: 8,
            data: []
        }
    ]
});

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: {
                color: '#f1f5f9',
                drawBorder: false,
            },
            ticks: {
                font: { family: "'Inter', sans-serif" },
                color: '#64748b'
            }
        },
        x: {
            grid: {
                display: false,
                drawBorder: false,
            },
            ticks: {
                font: { family: "'Inter', sans-serif" },
                color: '#64748b'
            }
        }
    }
};

onMounted(async () => {
    try {
        const response = await api.get('/seller/profit');
        profitData.value = response.data.data;
        
        if (profitData.value.chart_data) {
            chartConfig.value.labels = profitData.value.chart_data.map(item => item.date);
            chartConfig.value.datasets[0].data = profitData.value.chart_data.map(item => item.total);
        }
        chartDataReady.value = true;
    } catch (error) {
        console.error(error);
    }
});
</script>
