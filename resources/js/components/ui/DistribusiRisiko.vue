<template>
  <canvas ref="chartCanvas"></canvas>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import { Chart, BarController, BarElement, CategoryScale, LinearScale, Tooltip } from "chart.js";

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip);

const chartCanvas = ref(null);
let chartInstance = null;

async function fetchAndRender() {
  try {
    // Memanggil endpoint distribusi risiko
    const response = await axios.get("/distribusi-risiko-wilayah");
    const { labels, counts } = response.data;

    if (chartInstance) chartInstance.destroy();

    chartInstance = new Chart(chartCanvas.value, {
      type: "bar",
      data: {
        labels: labels,
        datasets: [{
          label: 'Jumlah Kelurahan',
          data: counts,
          backgroundColor: [
            "#3b82f6", // Biru untuk Rendah
            "#f59e0b", // Kuning untuk Sedang
            "#ef4444"  // Merah untuk Tinggi
          ],
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { enabled: true }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 1 } // Karena data berupa jumlah kelurahan
          }
        }
      }
    });
  } catch (error) {
    console.error("Gagal memuat data distribusi risiko:", error);
  }
}

onMounted(fetchAndRender);
</script>