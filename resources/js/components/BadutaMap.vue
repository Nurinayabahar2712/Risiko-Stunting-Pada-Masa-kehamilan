<template>
  <div id="map" class="w-full h-[500px]"></div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
import axios from 'axios'

onMounted(async () => {
  const map = L.map('map').setView([-4.016, 119.630], 13)

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map)

  try {
    const response = await axios.get('/api/baduta-locations')
    const locations = response.data

    console.log('Data lokasi:', locations)

    const isValidCoordinate = (val: any) =>
      val !== null && val !== undefined && val !== '' && !isNaN(parseFloat(val))

    // Marker BADUTA
    locations
      .filter((item: any) => item.kategori === 'BADUTA')
      .forEach((item: any) => {
        if (isValidCoordinate(item.latitude) && isValidCoordinate(item.longitude)) {
          const icon = L.icon({
            iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png`,
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowUrl: `https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png`,
            shadowSize: [41, 41]
          })

          const popupContent = `
            <div>
              <strong>Nama:</strong> ${item.nama}<br>
              <strong>Kategori:</strong> ${item.kategori}<br>
              <button onclick="window.location='/baduta/${item.penduduk_nik}'" style="margin-top: 8px; padding: 4px 8px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Detail
              </button>
            </div>
          `

          L.marker([parseFloat(item.latitude), parseFloat(item.longitude)], { icon })
            .addTo(map)
            .bindPopup(popupContent)
        }
      })

    // Marker BUMIL
    locations
      .filter((item: any) => item.kategori === 'BUMIL')
      .forEach((item: any) => {
        if (isValidCoordinate(item.latitude) && isValidCoordinate(item.longitude)) {
          const icon = L.icon({
            iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-gold.png`,
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowUrl: `https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png`,
            shadowSize: [41, 41]
          })

          const popupContent = `
            <div>
              <strong>Nama:</strong> ${item.nama}<br>
              <strong>Kategori:</strong> ${item.kategori}<br>
              <button onclick="window.location='/bumil/${item.penduduk_nik}'" style="margin-top: 8px; padding: 4px 8px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Detail
              </button>
            </div>
          `

          L.marker([parseFloat(item.latitude), parseFloat(item.longitude)], { icon })
            .addTo(map)
            .bindPopup(popupContent)
        }
      })
  } catch (error) {
    console.error('Gagal mengambil data lokasi:', error)
  }
})
</script>

<style>
#map {
  height: 500px;
}
#map {
  height: 500px; /* Tinggi peta */
  z-index: 1; /* Set z-index peta */
  position: relative; /* Pastikan peta bersifat relatif */
}

.sidebar {
  z-index: 10; /* Set z-index sidebar lebih tinggi */
  position: relative; /* Pastikan sidebar bersifat relatif */
}
</style>