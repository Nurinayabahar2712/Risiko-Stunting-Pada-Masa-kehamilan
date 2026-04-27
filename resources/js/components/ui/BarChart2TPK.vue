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

const chartRef = ref<HTMLCanvasElement | null>(null);
let chartInstance: Chart | null = null;

const createChart = async () => {
  const response = await axios.get('/api/grafik-stunting-oleh-tpk');
  const result = response.data;

  const labels = ['Stunting', 'Tidak Stunting'];

  let badutaDataMap: Record<string, number> = {
    'Stunting': 0,
    'Tidak Stunting': 0,
  };
  let bumilDataMap: Record<string, number> = {
    'Stunting': 0,
    'Tidak Stunting': 0,
  };

  result.forEach((item: any) => {
    if (item.kategori === 'Baduta') {
      if (item.stunting === 'Ya') badutaDataMap['Stunting'] = item.total;
      else badutaDataMap['Tidak Stunting'] = item.total;
    } else if (item.kategori === 'Bumil') {
      if (item.stunting === 'Beresiko') bumilDataMap['Stunting'] = item.total;
      else bumilDataMap['Tidak Stunting'] = item.total;
    }
  });

  if (chartInstance) {
    chartInstance.destroy();
    chartInstance = null;
  }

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
            borderRadius: 0,
            barThickness: 30,
          },
          {
            label: 'Bumil',
            data: labels.map(label => bumilDataMap[label] || 0),
            backgroundColor: 'rgba(15, 32, 64, 0.8)',
            borderRadius: 0,
            barThickness: 30,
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
    grid: { display: false }, // Ubah dari true ke false
    title: {
      display: false,
      text: 'Jumlah',
      font: { size: 14 },
    },
  },
  x: {
    grid: { display: false },
    ticks: {
      font: { size: 12 },
    },
  },
},

      },
    });
  }
};

onMounted(createChart);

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
