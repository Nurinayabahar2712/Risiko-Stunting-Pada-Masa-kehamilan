<template>
  <div class="mt-6 bg-[#071556] p-6 rounded-xl shadow w-full border border-white">
    <h2 class="text-lg font-bold mb-4 text-white">
      Calon Ibu atau Bayi yang Terpapar Asap Rokok
    </h2>
    <div class="text-sm mb-2 text-white">
      {{ terpapar }} dari {{ total }} terpapar asap rokok
    </div>
    <div class="w-full bg-gray-200 rounded-full h-6 overflow-hidden">
      <div
        class="bg-yellow-500 h-6 rounded-full text-white text-sm flex items-center justify-center"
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
const terpapar = ref(0)

const percentage = computed(() =>
  total.value > 0 ? (terpapar.value / total.value) * 100 : 0
)

onMounted(async () => {
  try {
    const res = await axios.get(`/api/perokok-terpapar/${props.kecamatan}`)
    total.value = res.data.total
    terpapar.value = res.data.terpapar
  } catch (err) {
    console.error('Gagal mengambil data paparan rokok:', err)
  }
})
</script>
