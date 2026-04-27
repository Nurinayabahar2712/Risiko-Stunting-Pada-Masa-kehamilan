<template>
  <div class="mt-6 bg-[#071556] p-6 rounded-xl shadow w-full border border-white">
    <h2 class="text-lg font-bold mb-4 text-white">
      Bayi Lahir Prematur (Usia Kehamilan < 37 Minggu)
    </h2>
    <div class="text-sm mb-2 text-white">
      {{ prematur }} dari {{ total }} lahir prematur
    </div>
    <div class="w-full bg-gray-200 rounded-full h-6 overflow-hidden">
      <div
        class="bg-red-500 h-6 rounded-full text-white text-sm flex items-center justify-center"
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
const prematur = ref(0)

const percentage = computed(() =>
  total.value > 0 ? (prematur.value / total.value) * 100 : 0
)

onMounted(async () => {
  try {
    const res = await axios.get(`/api/kasus-prematur/${props.kecamatan}`)
    total.value = res.data.total
    prematur.value = res.data.prematur
  } catch (err) {
    console.error('Gagal mengambil data prematur:', err)
  }
})
</script>
