<template>
  <div class="p-4 bg-white rounded-lg shadow-sm">
    <Line :data="chartData" :options="chartOptions" />
  </div>
</template>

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
} from 'chart.js';
import { Line } from 'vue-chartjs';
import { computed } from 'vue';

// Registrasi plugin Chart.js
ChartJS.register(Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement);

// Tipe data kunjungan (Data Rutin)
interface Kunjungan {
  tanggal_kunjungan: string;
  usia_kehamilan: number | string;
  berat_badan_saat_ini: string;
  indeks_massa_tubuh: string;
  kadar_hemoglobin: string;
  LILA: string;
}

// Tipe data Data Awal (Data Induk Bumil)
interface BumilAwal {
  created_at: string;        // Tanggal daftar (default)
  tgl_kunjungan?: string;    // Tanggal kejadian (jika ada)
  usia_kehamilan: number;
  berat_badan_saat_ini: string;
  indeks_massa_tubuh: string;
  kadar_hemoglobin: string;
  LILA: string;
}

const props = defineProps<{
  kunjungan: Kunjungan[];
  dataAwal?: BumilAwal; // Tambahan: Menerima data awal
}>();

// Data grafik
const chartData = computed(() => {
  // 1. Siapkan Array Kosong
  const labels: string[] = [];
  const berat: number[] = [];
  const imt: number[] = [];
  const hb: number[] = [];
  const lila: number[] = [];

  // 2. MASUKKAN DATA AWAL (Titik Nol)
  if (props.dataAwal) {
    // Tentukan tanggal mana yang dipakai (prioritas tgl_kunjungan, kalau tidak ada pakai created_at)
    const rawDate = props.dataAwal.tgl_kunjungan || props.dataAwal.created_at || 'Awal';
    // Ambil tanggalnya saja (YYYY-MM-DD) jika formatnya panjang
    const cleanDate = rawDate.substring(0, 10); 

    labels.push(`Awal (${cleanDate}) - ${props.dataAwal.usia_kehamilan} mg`);
    berat.push(Number(props.dataAwal.berat_badan_saat_ini));
    imt.push(Number(props.dataAwal.indeks_massa_tubuh));
    hb.push(Number(props.dataAwal.kadar_hemoglobin));
    lila.push(Number(props.dataAwal.LILA));
  }

  // 3. MASUKKAN DATA KUNJUNGAN (Titik Berikutnya)
  // Kita urutkan dulu berdasarkan tanggal biar garisnya tidak ruwet
  const sortedKunjungan = [...props.kunjungan].sort((a, b) => 
    new Date(a.tanggal_kunjungan).getTime() - new Date(b.tanggal_kunjungan).getTime()
  );

  sortedKunjungan.forEach((item, index) => {
    labels.push(`Kunjungan ${index + 1} (${item.tanggal_kunjungan})`);
    berat.push(Number(item.berat_badan_saat_ini));
    imt.push(Number(item.indeks_massa_tubuh));
    hb.push(Number(item.kadar_hemoglobin));
    lila.push(Number(item.LILA));
  });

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
        label: 'IMT',
        data: imt,
        borderColor: 'rgba(255, 206, 86, 1)',
        backgroundColor: 'rgba(255, 206, 86, 0.2)',
        tension: 0.3,
      },
      {
        label: 'Kadar Hemoglobin (g/dL)',
        data: hb,
        borderColor: 'rgba(75, 192, 192, 1)', // Warna Hijau Tosca
        backgroundColor: 'rgba(75, 192, 192, 0.2)',
        tension: 0.3,
      },
      {
        label: 'LILA (cm)',
        data: lila,
        borderColor: 'rgba(153, 102, 255, 1)', // Warna Ungu
        backgroundColor: 'rgba(153, 102, 255, 0.2)',
        tension: 0.3,
      },
    ],
  };
});

// Opsi grafik
const chartOptions = {
  responsive: true,
  maintainAspectRatio: false, // Agar grafik menyesuaikan tinggi container
  plugins: {
    legend: {
      position: 'top' as const,
    },
    title: {
      display: true,
      text: 'Grafik Perkembangan Kesehatan Ibu',
    },
  },
  scales: {
    y: {
      beginAtZero: false, // Biar grafik lebih detail (tidak mulai dari 0 jika angkanya besar)
      title: {
        display: true,
        text: 'Nilai'
      }
    }
  }
};
</script>

<style scoped>
/* Pastikan container punya tinggi minimal */
div {
  min-height: 300px;
}
</style>