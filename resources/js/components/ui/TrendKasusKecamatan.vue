<template>
  <div class="w-full h-[350px] bg-white p-4 rounded-xl border">
    <canvas ref="trendChart"></canvas>
  </div>
</template>

<script setup>
import axios from 'axios'; // Import axios for HTTP requests
import { ref, onMounted } from "vue";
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
const chartInstance = ref(null);

async function loadPrediction() {
  try {
    // 1. Lakukan request menggunakan axios
    const response = await axios.post("/predict-stunting", {
      asi: 1.0, 
      rokok: 0.0,
      air: 4.0,
      jamban: 1.0
    });

    // 2. Axios menyimpan data hasil respon di properti .data
    const json = response.data;

    // Baris 'if (!res.ok)' DIHAPUS karena Axios otomatis masuk ke 'catch' jika error.

    // 3. Logika untuk menggambar grafik
    if (chartInstance.value) {
      chartInstance.value.destroy(); 
    }

    chartInstance.value = new Chart(trendChart.value, {
      type: "line",
      data: {
        labels: json.labels,
        datasets: Object.entries(json.series).map(([name, data]) => ({
          label: name,
          data: data,
          borderColor: "#071556",
          backgroundColor: "rgba(7, 21, 86, 0.1)",
          tension: 0.4,
          fill: true
        }))
      },
      options: {
        responsive: true,
        maintainAspectRatio: false
      }
    });

  } catch (error) {
    // Menampilkan pesan error yang lebih detail dari Laravel jika ada
    const errorMessage = error.response?.data?.message || error.message;
    console.error("Gagal memuat prediksi:", errorMessage);
  }
}


onMounted(loadPrediction);
</script>