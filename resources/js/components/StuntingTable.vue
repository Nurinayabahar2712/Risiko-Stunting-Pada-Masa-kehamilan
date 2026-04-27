<template>
  <div class="overflow-x-auto mt-6 bg-white p-2 rounded-lg shadow w-full">
    <table class="overflow-x-auto shadow text-[13px] text-left text-gray-700 border ronded-lg ml-8 bg-gray-200">
      <thead class="bg-[#071556] text-white">
        <tr>
          <th class="px-4 py-2 border">Nama Kelurahan</th>
          <th class="px-4 py-2 border">Jumlah Bayi Stunting</th>
          <th class="px-4 py-2 border">Proporsi Bayi Stunting</th>
          <th class="px-4 py-2 border">Jumlah Ibu Stunting</th>
          <th class="px-4 py-2 border">Proporsi Ibu Stunting</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(item, index) in stuntingData" :key="index" class="hover:bg-gray-100">
          <td class="px-4 py-2 border">{{ item.kelurahan }}</td>
          <td class="px-4 py-2 border">{{ item.bayi_stunting }}</td>
          <td class="px-4 py-2 border">{{ item.proporsi_bayi }}</td>
          <td class="px-4 py-2 border">{{ item.ibu_stunting }}</td>
          <td class="px-4 py-2 border">{{ item.proporsi_ibu }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script lang="ts" setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const props = defineProps<{ kecamatan: string }>()
const stuntingData = ref<any[]>([])

onMounted(async () => {
  try {
    const res = await axios.get(`/api/stunting-per-kelurahan/${props.kecamatan}`)
    stuntingData.value = res.data
  } catch (e) {
    console.error('Gagal mengambil data stunting per kelurahan:', e)
  }
})
</script>
