<template>
  <div class="chart-container">
    <canvas id="kategoriChartTPK"></canvas>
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
  BarController,
} from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip, Legend, Title);

const dataTPK = ref<any[]>([]);

// Gunakan warna yang sama dengan chart sebelumnya
const colors = {
  BADUTA: 'rgba(15, 32, 64, 0.7)',
  BUMIL: 'rgba(21, 42, 89, 0.7)',
  CATIN: 'rgba(30, 58, 138, 0.7)',
  Pasca_Persalinan: 'rgba(49, 75, 150, 0.7)',
  Penduduk: 'rgba(70, 95, 170, 0.7)',
};

onMounted(async () => {
  try {
    const response = await axios.get('/api/kategori-oleh-tpk');
    dataTPK.value = response.data;

    const labels = dataTPK.value.map((item) => item.kecamatan);

    const chartData = {
      labels,
      datasets: [
        {
          label: 'BADUTA',
          data: dataTPK.value.map((item) => item.BADUTA || 0),
          backgroundColor: colors.BADUTA,
        },
        {
          label: 'BUMIL',
          data: dataTPK.value.map((item) => item.BUMIL || 0),
          backgroundColor: colors.BUMIL,
        },
        {
          label: 'CATIN',
          data: dataTPK.value.map((item) => item.CATIN || 0),
          backgroundColor: colors.CATIN,
        },
        {
          label: 'Pasca Persalinan',
          data: dataTPK.value.map((item) => item['Pasca Persalinan'] || 0),
          backgroundColor: colors.Pasca_Persalinan,
        },
        {
          label: 'Penduduk',
          data: dataTPK.value.map((item) => item.Penduduk || 0),
          backgroundColor: colors.Penduduk,
        },
      ],
    };

    // Hitung nilai maksimum dari semua data untuk Y-axis
    const allDataValues = chartData.datasets.flatMap(dataset => dataset.data as number[]);
    const maxValue = Math.max(...allDataValues);
    const maxYAxis = maxValue * 2;

    const ctx = document.getElementById('kategoriChartTPK') as HTMLCanvasElement;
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
            display: false, // Samakan: sembunyikan legenda
          },
          title: {
            display: false, // Samakan: tidak perlu judul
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
    console.error('Gagal mengambil data kategori oleh TPK:', error);
  }
});
</script>

<style scoped>
.chart-container {
  position: relative;
  width: 100%;
  height: 400px;
}

canvas {
  width: 100% !important;
  height: 100% !important;
}
</style>
