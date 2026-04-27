<template>
  <Head title="Tren Prediksi Risiko Stunting" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 space-y-6 bg-gray-100 min-h-screen">

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-[#071556] text-white rounded-xl p-5 shadow-lg">
          <p class="text-sm opacity-80">Total Kasus Stunting</p>
          <h1 class="text-3xl font-bold">{{ summary?.total_kasus ?? 0 }}</h1>
          <p class="text-sm">Kasus tercatat</p>
          <div class="text-xs text-blue-200 mt-2">
            Data riil dari database penduduk
          </div>
        </div>

        <div class="bg-[#071556] text-white rounded-xl p-5 shadow-lg">
          <p class="text-sm opacity-80">Prediksi Risiko Stunting (Kota)</p>
          <h1 class="text-3xl font-bold">{{ summary?.prediksi_kota ?? 0 }}</h1>
          <p class="text-sm">Estimasi kasus baru</p>
          <div class="text-xs text-green-400 mt-2">
            Hasil pengolahan Model ARIMAX
          </div>
        </div>

        <div class="bg-[#071556] text-white rounded-xl p-5 shadow-lg">
          <p class="text-sm opacity-80">Wilayah Risiko Tinggi</p>
          <h1 class="text-3xl font-bold">{{ summary?.wilayah_berisiko ?? 0 }}</h1>
          <p class="text-sm">Kelurahan kritis</p>
          <div class="text-xs text-red-400 mt-2">
            Memerlukan intervensi segera
          </div>
        </div>

      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-white rounded-xl border overflow-hidden">
          <div class="bg-[#071556] text-white px-4 py-2 font-semibold">
            Trend & Prediksi Kasus Stunting di Kota Parepare
          </div>
          <div class="p-4"> 
            <TrendKasus />
          </div>
        </div>


        <div class="bg-white rounded-xl border overflow-hidden">
          <div class="bg-[#071556] text-white px-4 py-2 font-semibold">
            Distribusi Wilayah Kelurahan Risiko Stunting
          </div>
          <div class="p-4 h-[350px]">
            <DistribusiRisiko />
          </div>

          <!-- Persentase -->
          <div class="grid grid-cols-3 text-center text-sm pb-4">
            <div>
              <p class="font-bold">{{ distribusi?.rendah ?? 0 }}%</p>
              <p class="text-gray-500">Risiko Rendah</p>
            </div>
            <div>
              <p class="font-bold">{{ distribusi?.sedang ?? 0 }}%</p>
              <p class="text-gray-500">Risiko Sedang</p>
            </div>
            <div>
              <p class="font-bold">{{ distribusi?.tinggi ?? 0 }}%</p>
              <p class="text-gray-500">Risiko Tinggi</p>
            </div>
          </div>
          </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import TrendKasus from "@/components/ui/TrendKasus.vue";
import DistribusiRisiko from "@/components/ui/DistribusiRisiko.vue";

// Definisikan props dari Laravel/Inertia
defineProps<{
  summary: {
    total_kasus: number;
    prediksi_kota: number;
    wilayah_berisiko: number;
  },
  distribusi: {
    rendah: number;
    sedang: number;
    tinggi: number;
  }
}>();

const breadcrumbs = [
  { title: 'Beranda', href: '/dashboard' },
  { title: 'Tren Prediksi Risiko Stunting', href: '/tren-stunting' }
];
</script>