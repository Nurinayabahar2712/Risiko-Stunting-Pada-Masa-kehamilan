<template>
  <div class="chart-container">
    <canvas id="LineChart"></canvas>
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

// Warna default (biru tua ke biru muda) untuk dataset yang muncul
const defaultColors = [
  { borderColor: 'rgba(15, 32, 64, 1)', backgroundColor: 'rgba(15, 32, 64, 0.2)' },
  { borderColor: 'rgba(30, 58, 138, 1)', backgroundColor: 'rgba(30, 58, 138, 0.2)' },
  { borderColor: 'rgba(49, 75, 150, 1)', backgroundColor: 'rgba(49, 75, 150, 0.2)' },
  { borderColor: 'rgba(70, 95, 170, 1)', backgroundColor: 'rgba(70, 95, 170, 0.2)' },
  { borderColor: 'rgba(100, 120, 200, 1)', backgroundColor: 'rgba(100, 120, 200, 0.2)' },
];

onMounted(async () => {
  const response = await axios.get('/api/grafik-stunting-per-bulan');
  const data: StuntingData[] = response.data;

  // Ambil semua label waktu unik (misal: bulan)
  const labels = [...new Set(data.map(item => item.waktu))];

  // Ambil semua kategori unik
  const kategoriSet = new Set(data.map(item => item.kategori));
  const kategoris = Array.from(kategoriSet);

  // Buat dataset dinamis sesuai kategori, data disesuaikan dengan label waktu
  const datasets = kategoris.map((kategori, idx) => {
    // Ambil warna, jika lebih dari defaultColors, ulangi warna dari awal
    const color = defaultColors[idx % defaultColors.length];

    // Data tiap label waktu untuk kategori ini, isi 0 jika tidak ada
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

  const ctx = document.getElementById('LineChart') as HTMLCanvasElement;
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
      text: 'Perkembangan Kasus Stunting per Bulan',
    },
    legend: {
      display: false,  // <-- ini yang diubah supaya legend hilang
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
