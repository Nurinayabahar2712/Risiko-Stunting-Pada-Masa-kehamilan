<script setup lang="ts">
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  LineElement,
  CategoryScale,
  LinearScale,
  PointElement,
  ChartOptions,
} from 'chart.js';
import { Line } from 'vue-chartjs';
import { computed, reactive } from 'vue';

ChartJS.register(Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement);

interface Kunjungan {
  tanggal_kunjungan: string;
  berat_badan: string;
  tinggi_badan: string;
  panjang_badan?: string;
  lingkar_kepala?: string;
  lingkar_lengan?: string;
}

const props = defineProps<{
  kunjungan: Kunjungan[];
}>();

const chartData = computed(() => {
  const labels = props.kunjungan.map(item => item.tanggal_kunjungan);
  const parseOrZero = (val?: string) => (val ? parseFloat(val) : 0);
  
  const berat = props.kunjungan.map(item => parseOrZero(item.berat_badan));
  const tinggi = props.kunjungan.map(item => parseOrZero(item.tinggi_badan));
  const panjang = props.kunjungan.map(item => parseOrZero(item.panjang_badan));
  const lingkarKepala = props.kunjungan.map(item => parseOrZero(item.lingkar_kepala));
  const lingkarLengan = props.kunjungan.map(item => parseOrZero(item.lingkar_lengan));

  return {
    labels,
    datasets: [
      {
        label: 'Berat Badan (kg)',
        data: berat,
        borderColor: 'rgba(54, 162, 235, 1)',
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        tension: 0.3,
      },
      {
        label: 'Tinggi Badan (cm)',
        data: tinggi,
        borderColor: 'rgba(255, 99, 132, 1)',
        backgroundColor: 'rgba(255, 99, 132, 0.2)',
        tension: 0.3,
      },
      {
        label: 'Panjang Badan (cm)',
        data: panjang,
        borderColor: 'rgba(255, 206, 86, 1)',
        backgroundColor: 'rgba(255, 206, 86, 0.2)',
        tension: 0.3,
      },
      {
        label: 'Lingkar Kepala (cm)',
        data: lingkarKepala,
        borderColor: 'rgba(75, 192, 192, 1)',
        backgroundColor: 'rgba(75, 192, 192, 0.2)',
        tension: 0.3,
      },
      {
        label: 'Lingkar Lengan (cm)',
        data: lingkarLengan,
        borderColor: 'rgba(153, 102, 255, 1)',
        backgroundColor: 'rgba(153, 102, 255, 0.2)',
        tension: 0.3,
      },
    ],
  };
});

const chartOptions = reactive<ChartOptions<'line'>>({
  responsive: true,
  maintainAspectRatio: false, // Prevents the chart from resizing
  plugins: {
    legend: {
      position: 'top',
    },
    title: {
      display: true,
      text: 'Perkembangan Baduta',
    },
  },
});
</script>

<template>
  <div class="card">
    <div class="card-body">
      <Line :data="chartData" :options="chartOptions" style="height: 300px;" />
    </div>
  </div>
</template>

<style scoped>
.card {
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 16px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.card-body {
  position: relative;
}
</style>