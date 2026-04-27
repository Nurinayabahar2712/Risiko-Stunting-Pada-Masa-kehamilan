<template>
  <div class="chart-container">
    <canvas id="kategoriChart"></canvas>
  </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue';
import axios from 'axios';
import {
  Chart,
  BarElement,
  CategoryScale,
  LinearScale,
  Tooltip,
  Legend,
  Title,
  BarController
} from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip, Legend, Title);

const dataPerKecamatan = ref<any[]>([]);

const colors = {
  BADUTA: 'rgba(15, 32, 64, 0.7)',         // navy dark blue
  BUMIL: 'rgba(21, 42, 89, 0.7)',          // darker blue
  CATIN: 'rgba(30, 58, 138, 0.7)',         // medium dark blue
  Pasca_Persalinan: 'rgba(49, 75, 150, 0.7)', // royal blue dark
  Penduduk: 'rgba(70, 95, 170, 0.7)',      // lighter dark blue
};

onMounted(async () => {
  try {
    const response = await axios.get('/api/kategori-per-kecamatan');
    dataPerKecamatan.value = response.data;

    const labels = dataPerKecamatan.value.map((item) => item.kecamatan);

    const chartData = {
      labels,
      datasets: [
        {
          label: 'BADUTA',
          data: dataPerKecamatan.value.map((item) => item.BADUTA),
          backgroundColor: colors.BADUTA,
        },
        {
          label: 'BUMIL',
          data: dataPerKecamatan.value.map((item) => item.BUMIL),
          backgroundColor: colors.BUMIL,
        },
        {
          label: 'CATIN',
          data: dataPerKecamatan.value.map((item) => item.CATIN),
          backgroundColor: colors.CATIN,
        },
        {
          label: 'Pasca Persalinan',
          data: dataPerKecamatan.value.map((item) => item['Pasca Persalinan']),
          backgroundColor: colors.Pasca_Persalinan,
        },
        {
          label: 'Penduduk',
          data: dataPerKecamatan.value.map((item) => item.Penduduk),
          backgroundColor: colors.Penduduk,
        },
      ],
    };

    // Cari nilai maksimum dari semua dataset untuk setting max sumbu Y
    const allDataValues = chartData.datasets.flatMap(dataset => dataset.data as number[]);
    const maxValue = Math.max(...allDataValues);
    const maxYAxis = maxValue * 2;

    const ctx = document.getElementById('kategoriChart') as HTMLCanvasElement;
    new Chart(ctx, {
      type: 'bar',
      data: chartData,
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false,
        },
        plugins: {
          legend: {
            display: false,
          },
          title: {
            display: false,
            text: 'Jumlah Data Kategori Per-Kecamatan',
          },
          tooltip: {
            mode: 'index',
            intersect: false,
          },
        },
        scales: {
          x: {
            stacked: false,
          },
          y: {
            stacked: false,
            beginAtZero: true,
            max: maxYAxis,
            grid: {
              display: false,
            },
          },
        },
      },
    });
  } catch (error) {
    console.error('Gagal mengambil data kategori per kecamatan:', error);
  }
});
</script>

<style scoped>
.chart-container {
  position: relative;
  width: 100%;
  height: 400px; /* Sesuaikan tinggi jika perlu */
}

canvas {
  width: 100% !important;
  height: 100% !important;
}
</style>
