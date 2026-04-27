<template>
  <div class="chart-wrapper">
    <div class="chart-container">
      <canvas ref="chartRef"></canvas>
    </div>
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
            borderColor: 'rgba(100, 149, 237, 1)',
            borderWidth: 1,
          },
          {
            label: 'Bumil',
            data: labels.map(label => bumilDataMap[label] || 0),
            backgroundColor: 'rgba(15, 32, 64, 0.8)',
            borderColor: 'rgba(15, 32, 64, 1)',
            borderWidth: 1,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          title: {
            display: true,
            text: 'Distribusi Status Stunting Baduta & Bumil',
            font: {
              size: 20,
              weight: 'bold',
            },
            padding: { top: 20, bottom: 20 },
          },
          legend: {
            display: true,
            position: 'top',
            labels: {
              font: { size: 14 },
              boxWidth: 20,
            },
          },
          tooltip: {
            enabled: true,
            backgroundColor: '#f8f8f8',
            titleColor: '#333',
            bodyColor: '#000',
            borderColor: '#ddd',
            borderWidth: 1,
            titleFont: { weight: 'bold' },
            bodyFont: { size: 14 },
          },
        },
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Jumlah',
              font: { size: 16 },
            },
            ticks: {
              font: { size: 12 },
              stepSize: 1,
            },
            grid: { color: '#eee' },
          },
          x: {
            title: {
              display: true,
              text: 'Kategori Status Stunting',
              font: { size: 16 },
            },
            ticks: {
              font: { size: 12 },
            },
            grid: { color: '#f0f0f0' },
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
.chart-wrapper {
  width: 100%;
  max-width: 100%;
  overflow-x: auto;
}

.chart-container {
  position: relative;
  width: 100%;
  height: 500px;
  min-width: 600px; /* agar tampil utuh di modal besar */
}

canvas {
  width: 100% !important;
  height: 100% !important;
}
</style>
