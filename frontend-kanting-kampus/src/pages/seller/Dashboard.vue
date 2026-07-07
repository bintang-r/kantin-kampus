<template>
    <div>
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-slate-800">Dashboard</h2>
            <p class="text-slate-500 mt-1">Ringkasan aktivitas hari ini</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" v-if="dashboardData">
            <!-- Card 1 -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center items-start group hover:border-indigo-500 hover:shadow-md transition-all">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <h6 class="text-slate-500 font-medium mb-1">Total Pesanan</h6>
                <h2 class="text-3xl font-extrabold text-slate-800">{{ dashboardData.total_pesanan_hari_ini }}</h2>
            </div>
            
            <!-- Card 2 -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center items-start group hover:border-amber-500 hover:shadow-md transition-all">
                <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 mb-4 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h6 class="text-slate-500 font-medium mb-1">Pesanan Pending</h6>
                <h2 class="text-3xl font-extrabold text-slate-800">{{ dashboardData.pesanan_pending }}</h2>
            </div>
            
            <!-- Card 3 -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center items-start group hover:border-blue-500 hover:shadow-md transition-all">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-4 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
                <h6 class="text-slate-500 font-medium mb-1">Pesanan Diproses</h6>
                <h2 class="text-3xl font-extrabold text-slate-800">{{ dashboardData.pesanan_diproses }}</h2>
            </div>
            
            <!-- Card 4 -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center items-start group hover:border-emerald-500 hover:shadow-md transition-all">
                <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-4 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h6 class="text-slate-500 font-medium mb-1">Pesanan Selesai</h6>
                <h2 class="text-3xl font-extrabold text-slate-800">{{ dashboardData.pesanan_selesai }}</h2>
            </div>
        </div>
        
        <!-- Big Card -->
        <div class="bg-slate-900 rounded-3xl shadow-xl overflow-hidden relative" v-if="dashboardData">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900 to-indigo-900 mix-blend-multiply"></div>
            <div class="relative p-8 md:p-12 flex flex-col md:flex-row items-center justify-between">
                <div class="mb-6 md:mb-0 text-center md:text-left">
                    <h5 class="text-indigo-200 font-medium text-lg mb-2">Total Pendapatan Hari Ini</h5>
                    <h1 class="text-4xl md:text-6xl font-extrabold text-white tracking-tight">Rp {{ dashboardData.total_pendapatan_hari_ini || 0 }}</h1>
                </div>
                <div class="w-20 h-20 bg-indigo-500/30 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>

        <div v-if="!dashboardData" class="min-h-[50vh] flex justify-center items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-indigo-200 border-t-indigo-600"></div>
        </div>
        
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:p-8 mt-8" v-if="dashboardData && chartDataReady">
            <h5 class="text-xl font-bold text-slate-800 mb-6">Tren Pesanan 7 Hari Terakhir</h5>
            <div class="h-80 w-full">
                <Bar :data="chartConfig" :options="chartOptions" />
            </div>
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

const dashboardData = ref(null);
const chartDataReady = ref(false);

const chartConfig = ref({
    labels: [],
    datasets: [
        {
            label: 'Jumlah Pesanan',
            backgroundColor: '#f59e0b',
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
                stepSize: 1,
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
        const response = await api.get('/seller/dashboard');
        dashboardData.value = response.data.data;

        if (dashboardData.value.chart_data) {
            chartConfig.value.labels = dashboardData.value.chart_data.map(item => item.date);
            chartConfig.value.datasets[0].data = dashboardData.value.chart_data.map(item => item.total_pesanan);
        }
        chartDataReady.value = true;
    } catch (error) {
        console.error(error);
    }
});
</script>
