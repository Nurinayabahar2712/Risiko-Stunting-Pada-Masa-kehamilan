<script lang="ts" setup>
import { ref, onMounted } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import UmurChart from '@/components/UmurChart.vue'
import StuntingTable from '@/components/StuntingTable.vue'
import TTDProgress from '@/components/TTDProgress.vue'
import IbuAnakLebih2Progress from '@/components/IbuAnakLebih2Progress.vue'
import AksesAirLayakProgress from '@/components/AksesAirLayakProgress.vue'
import Prematur from '@/components/Prematur.vue'
import PerokokTerpapar from '@/components/PerokokTerpapar.vue'
import Kontrasepsi from '@/components/Kontrasepsi.vue'
import KonsumsiTabletTambahDarah from '@/components/KonsumsiTabletTambahDarah.vue'
import axios from 'axios'

const props = defineProps<{ kecamatan: string }>()

const balitaLaki = ref(0)
const balitaPerempuan = ref(0)
const bumilUsiaRemaja = ref(0)
const bumilUsiaIdeal = ref(0)
const bumilUsiaRisiko = ref(0)
const jumlahBaduta = ref<number | null>(null)
const jumlahCatin = ref<number | null>(null)
const jumlahBumil = ref<number | null>(null)
const jumlahPascaPersalinan = ref<number | null>(null)

onMounted(async () => {
  try {
    const response = await axios.get(`/api/sebaran/${props.kecamatan}`)
    const data = response.data
    balitaLaki.value = data.baduta_laki
    balitaPerempuan.value = data.baduta_perempuan
    jumlahBaduta.value = data.baduta
    jumlahCatin.value = data.catin
    jumlahBumil.value = data.bumil
    jumlahPascaPersalinan.value = data.pasca_persalinan
    bumilUsiaRemaja.value = data.bumil_usia_remaja
    bumilUsiaIdeal.value = data.bumil_usia_ideal
    bumilUsiaRisiko.value = data.bumil_usia_risiko

  } catch (error) {
    console.error('Gagal mengambil data:', error)
  }
})

const breadcrumbs = [
  { title: 'Beranda', href: '/dashboard' },
  { title: `Dashboard Kecamatan ${props.kecamatan}`, href: `/sebaran/${props.kecamatan}`},
]
</script>


<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-5 bg-white-100 min-h-screen">
      <h1 class="text-lg font-bold mb-6 text-center text-black">
        DASHBOARD KECAMATAN {{ props.kecamatan.toUpperCase() }}
      </h1>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-screen-lg mx-auto">
        <!-- Total Baduta -->
        <div class="bg-[#071556] text-white p-6 rounded-3xl shadow w-full">
          <h2 class="text-lg font-bold mb-2">Total Baduta Tercatat</h2>
          <div class="text-5xl font-bold flex items-center gap-4">
            👶 {{ jumlahBaduta }}
          </div>
          <!-- Jenis kelamin -->
          <div class="mt-2 bg-[#071556] rounded-xl px-4 py-2 text-sm">
            <div class="flex justify-between text-center text-white">
              <span class="flex-1">👦 (Laki - Laki) : {{ balitaLaki }}</span>
              <span class="flex-1">|</span>
              <span class="flex-1">👧 (Perempuan) : {{ balitaPerempuan }}</span>
            </div>
          </div>
        </div>

        <!-- Total Bumil -->
        <div class="bg-[#071556] text-white p-6 rounded-3xl shadow w-full">
          <h2 class="text-lg font-bold mb-2">Total Ibu Hamil Tercatat</h2>
          <div class="text-5xl font-bold flex items-center gap-4">
            🤰 {{ jumlahBumil }}
          </div>
          <!-- Berdasarkan usia ibu -->
          <div class="mt-2 bg-[#071556] rounded-xl px-2 py-2 text-sm">
            <div class="grid grid-cols-1 md:grid-cols-3 text-white text-center gap-2">
              <div>🧒 Usia Remaja (&lt;20 thn): <strong>{{ bumilUsiaRemaja }}</strong></div>
              <div>👩 Usia Ideal (20–35 thn): <strong>{{ bumilUsiaIdeal }}</strong></div>
              <div>👵 Usia Risiko Tinggi (&gt;35 thn): <strong>{{ bumilUsiaRisiko }}</strong></div>
            </div>
          </div>
        </div>

        <!-- UmurChart -->
        <div class="bg-[#071556] p-6 rounded-3xl shadow w-full md:col-span-2">
          <UmurChart :kecamatan="props.kecamatan" /> <!-- Panggil komponen UmurChart -->
        </div>

        <!-- Data Stunting per Kelurahan -->
        <div class="bg-[#071556] text-white p-4 rounded-3xl shadow w-full md:col-span-2">
          <h2 class="text-lg font-bold mb-2">Data Stunting per Kelurahan</h2>
          <StuntingTable :kecamatan="props.kecamatan" />
        </div>

        <div class="bg-[#071556] text-white p-4 rounded-3xl shadow w-full md:col-flex-2">
          <!-- <TTDProgress :kecamatan="props.kecamatan" /> -->
          <KonsumsiTabletTambahDarah :kecamatan="props.kecamatan"/>
          <IbuAnakLebih2Progress :kecamatan="props.kecamatan"/>
          <AksesAirLayakProgress :kecamatan="props.kecamatan"/>
          </div>
          <div class="bg-[#071556] text-white p-4 rounded-3xl shadow w-full md:col-flex-2">
          <Prematur :kecamatan="props.kecamatan"/>
          <Kontrasepsi :kecamatan="props.kecamatan"/>
          <PerokokTerpapar :kecamatan="props.kecamatan"/>
          </div>
        </div>
      </div>

  </AppLayout>
</template>
<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
.animate-fade-in {
  animation: fadeIn 1s ease-in;
}
</style>