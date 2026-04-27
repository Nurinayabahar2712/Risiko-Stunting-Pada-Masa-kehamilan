<template>
<div class="mt-6 bg-[#071556] p-6 rounded-xl shadow w-full border border-white">
    <h2 class="text-lg font-bold mb-4 text-white">
      Ibu Hamil yang Menerima Tablet Tambah Darah (TTD)
    </h2>

    <div class="text-sm mb-2 text-white">
      {{ jumlahYa }} dari {{ totalBumil }} ibu hamil telah menerima Tablet Tambah Darah (TTD)
    </div>

    <div class="w-full bg-gray-200 rounded-full h-6">
      <div
        class="bg-green-500 h-6 rounded-full text-white text-sm flex items-center justify-center"
        :style="{ width: '${persentase}%' }"
      >
        {{ persentase }}%
      </div>
    </div>
  </div>
</template>

<script lang="ts" setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const jumlahYa = ref(0)
const totalBumil = ref(0)
const persentase = ref(0)
const props = defineProps<{ kecamatan: string }>()

onMounted(async () => {
  try {
    const res = await axios.get(`/api/bumil/ttd-ujung/${props.kecamatan}`)
    jumlahYa.value = res.data.jumlah_ya
    totalBumil.value = res.data.total
    persentase.value = totalBumil.value > 0 ? Math.round((jumlahYa.value / totalBumil.value) * 100) : 0
  } catch (error) {
    console.error('Gagal mengambil data TTD:', error)
  }
})
</script>