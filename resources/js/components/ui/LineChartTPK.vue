<template>
  <div class="chart-container">
    <canvas id="LineChartTPK"></canvas>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import axios from 'axios';
import {
  Chart,
  LineElement,
  PointElement,
  LineController,
  CategoryScale,
  LinearScale,
  Title,
  Tooltip,
  Legend,
} from 'chart.js';

Chart.register(LineElement, PointElement, LineController, CategoryScale, LinearScale, Title, Tooltip, Legend);

interface StuntingData {
  waktu: string;
  kategori: string;
  total: number;
}

const defaultColors = [
  { borderColor: 'rgba(15, 32, 64, 1)', backgroundColor: 'rgba(15, 32, 64, 0.2)' },
  { borderColor: 'rgba(30, 58, 138, 1)', backgroundColor: 'rgba(30, 58, 138, 0.2)' },
];

onMounted(async () => {
  const response = await axios.get('/api/grafik-stunting-per-bulan-oleh-tpk');
  const data: StuntingData[] = response.data;

  const labels = [...new Set(data.map(item => item.waktu))];

  const kategoris = ['Baduta', 'Bumil'];

  const datasets = kategoris.map((kategori, idx) => {
    const color = defaultColors[idx % defaultColors.length];
    const datasetData = labels.map(label => {
      const found = data.find(d => d.kategori === kategori && d.waktu === label);
      return found ? found.total : 0;
    });

    return {
      label: kategori,
      data: datasetData,
      borderColor: color.borderColor,
      backgroundColor: color.backgroundColor,
      fill: true,
      tension: 0.3,
      pointRadius: 4,
      pointHoverRadius: 6,
    };
  });

  const ctx = document.getElementById('LineChartTPK') as HTMLCanvasElement;
  new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets,
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        title: {
          display: false,
        },
        legend: {
          display: false,
          position: 'top',
        },
        tooltip: {
          mode: 'nearest',
          intersect: false,
        },
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            display: false,
          },
        },
        x: {
          grid: {
            display: false,
          },
        },
      },
    },
  });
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
