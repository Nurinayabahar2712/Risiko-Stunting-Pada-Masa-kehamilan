<template>
  <div class="w-full bg-white p-4 rounded-xl space-y-3">
    <div class="flex justify-end">
      <select v-model="level" class="border rounded px-3 py-1 text-sm bg-gray-50">
        <option value="kota">Kota Parepare</option>
        <option value="kecamatan">Per Kecamatan</option>
        <option value="kelurahan">Per Kelurahan</option>
      </select>
    </div>
    
    <div :class="level === 'kelurahan' ? 'h-[600px]' : 'h-[350px]'" class="transition-all duration-300">
      <canvas ref="trendChart"></canvas>
    </div>
  </div>
  
</template>

<script setup>
import axios from 'axios';
import { ref, onMounted, watch } from "vue";
import {
  Chart,
  LineController,
  LineElement,
  PointElement,
  LinearScale,
  CategoryScale,
  Tooltip,
  Legend
} from "chart.js";

Chart.register(
  LineController,
  LineElement,
  PointElement,
  LinearScale,
  CategoryScale,
  Tooltip,
  Legend
);

const trendChart = ref(null);
let chartInstance = null;
const level = ref("kecamatan"); // Nilai dari dropdown

async function loadTrendData() {
  try {
    // Mengirim level (kota/kecamatan/kelurahan) ke backend
    const response = await axios.post("/trend-kasus-dashboard", {
      level: level.value
    });

    const json = response.data;
    renderChart(json);
  } catch (error) {
    console.error("Gagal memuat tren kasus:", error);
  }
}


function renderChart(json) {
  if (chartInstance) chartInstance.destroy();

  chartInstance = new Chart(trendChart.value, {
    type: "line",
    data: {
      labels: json.labels || ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"],
      datasets: json.datasets
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          // Jika kelurahan, pindahkan ke kanan agar grafik tetap lebar ke bawah
          position: level.value === 'kelurahan' ? 'right' : 'bottom',
          labels: {
            boxWidth: 12,
            font: {
              size: 10 // Perkecil ukuran font legenda khusus kelurahan
            },
            padding: 10
          }
        }
      },
      layout: {
        padding: {
          left: 10,
          right: 10,
          top: 0,
          bottom: 10
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          suggestedMax: 10
        }
      }
    }
  });
}

// Pantau perubahan dropdown
watch(level, loadTrendData);
onMounted(loadTrendData);

</script>