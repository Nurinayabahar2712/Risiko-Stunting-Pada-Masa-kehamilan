<template>
  <div class="mt-6 bg-[#071556] p-6 rounded-xl shadow w-full border border-white">
    <h2 class="text-lg font-bold mb-4 text-white">
      Calon Ibu atau Ibu yang Menggunakan Alat Kontrasepsi
    </h2>
    <div class="text-sm mb-2 text-white">
      {{ menggunakan }} dari {{ total }} menggunakan kontrasepsi
    </div>
    <div class="w-full bg-gray-200 rounded-full h-6 overflow-hidden">
      <div
        class="bg-blue-500 h-6 rounded-full text-white text-sm flex items-center justify-center"
        :style="{ width: percentage + '%' }"
      >
        {{ percentage.toFixed(1) }}%
      </div>
    </div>
  </div>
</template>

<script lang="ts" setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

const props = defineProps<{ kecamatan: string }>()
const total = ref(0)
const menggunakan = ref(0)

const percentage = computed(() =>
  total.value > 0 ? (menggunakan.value / total.value) * 100 : 0
)

onMounted(async () => {
  try {
    const res = await axios.get(`/api/status-kontrasepsi/${props.kecamatan}`)
    total.value = res.data.total
    menggunakan.value = res.data.menggunakan
  } catch (err) {
    console.error('Gagal mengambil data kontrasepsi:', err)
  }
})
</script>
