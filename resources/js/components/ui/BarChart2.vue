<template>
  <div class="chart-container">
    <canvas ref="chartRef"></canvas>
  </div>
</template>

<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';
import axios from 'axios';
import {
  Chart,
  CategoryScale,
  LinearScale,
  Tooltip,
  Legend,
  Title,
  BarController,
  BarElement,
} from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip, Legend, Title);

// Ref untuk canvas
const chartRef = ref<HTMLCanvasElement | null>(null);

// Simpan instance Chart agar bisa dihancurkan
let chartInstance: Chart | null = null;

const createChart = async () => {
  const response = await axios.get('/api/grafik-stunting');
  const result = response.data;

  const labels = ['Ya', 'Tidak', 'Beresiko', 'Tidak Beresiko'];

  const badutaDataMap: Record<string, number> = {
    'Ya': 0,
    'Tidak': 0,
    'Beresiko': 0,
    'Tidak Beresiko': 0,
  };

  const bumilDataMap: Record<string, number> = {
    'Ya': 0,
    'Tidak': 0,
    'Beresiko': 0,
    'Tidak Beresiko': 0,
  };

  result.forEach((item: any) => {
    if (item.kategori === 'Baduta') {
      badutaDataMap[item.stunting] = item.total;
    } else if (item.kategori === 'Bumil') {
      bumilDataMap[item.stunting] = item.total;
    }
  });

  // 🔥 Hancurkan chart sebelumnya jika ada
  if (chartInstance) {
    chartInstance.destroy();
    chartInstance = null;
  }

  // 🎯 Buat chart baru jika canvas tersedia
  if (chartRef.value) {
    chartInstance = new Chart(chartRef.value, {
      type: 'bar',
      data: {
        labels,
        datasets: [
          {
            label: 'Baduta',
            data: labels.map(label => badutaDataMap[label] || 0),
            backgroundColor: 'rgba(100, 149, 237, 0.6)',
          },
          {
            label: 'Bumil',
            data: labels.map(label => bumilDataMap[label] || 0),
            backgroundColor: 'rgba(15, 32, 64, 0.8)',
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          title: { display: false },
          legend: { display: false },
          tooltip: { enabled: true },
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: { display: false },
          },
          x: {
            grid: { display: false },
          },
        },
      },
    });
  }
};

onMounted(createChart);

// 💧 Bersihkan chart saat komponen dihancurkan
onUnmounted(() => {
  if (chartInstance) {
    chartInstance.destroy();
    chartInstance = null;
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
