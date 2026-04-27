<template>
  <div class="bg-[#FAFAFA] min-h-screen">
  <!-- Topbar dengan judul dan dropdown -->
 <div class="bg-white shadow-md px-6 py-2 flex flex-col md:flex-row items-center justify-between gap-4 mb-8 sticky">
     <a href="/">
    <img src="/logo.png" alt="Logo" class="h-10 w-10 object-contain cursor-pointer" />
  </a>
  <div class="flex items-center gap-2 w-full md:w-auto">
    <label for="topik" class="text-sm text-[#37347E] font-medium">Pilih Topik:</label>
    <select
      id="topik"
      v-model="selectedTopik"
      class="border border-[#37347E] text-[#37347E] bg-white rounded-md px-4 py-1 focus:outline-none focus:ring-2 focus:ring-[#37347E] transition duration-150 w-full md:w-auto"
    >
      <option value="" disabled selected>Pilih Topik Edukasi</option>
      <option v-for="topik in daftarTopik" :key="topik" :value="topik">
        {{ topik }}
      </option>
    </select>
  </div>
</div>

  <!-- Gambar dan teks di bawah dropdown -->
   <div v-if="!selectedTopik" class="flex flex-col items-center my-5">
    <img
      src="/tampilan catin.png"
      class="w-200 h-auto transition-transform duration-200 hover:scale-105"
    />
   <p class="text-[#37347E] font-semibold text-2xl">CALON PENGANTIN</p>
  </div>

  <!-- Konten berdasarkan topik yang dipilih -->

  <!-- Perlu Diperhatikan -->
  <div
    v-if="selectedTopik === 'Perlu Diperhatikan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/kesehatan catin.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PEMERIKSAAN KESEHATAN PRANIKAH</h2>
        <p>
Calon pengantin perlu melakukan pemeriksaan kesehatan sebelum menikah, termasuk skrining penyakit menular (HIV, hepatitis B, dan sifilis), pemeriksaan golongan darah dan rhesus, status imunisasi (misalnya TT/Td), serta pemeriksaan hemoglobin. Tujuannya adalah untuk mencegah risiko pada ibu dan bayi di masa depan serta memastikan kesiapan fisik untuk kehamilan
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Perlu Diperhatikan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PERSIAPAN MENTAL DAN SOSIAL</h2>
        <p>
Selain kesehatan fisik, kesiapan mental dan emosional calon pengantin juga sangat penting. Mereka harus mampu mengelola stres, menjalin komunikasi yang baik, dan memiliki pemahaman bersama tentang pola asuh anak. Pendidikan tentang kesehatan reproduksi, pengasuhan positif, serta peran suami dalam mendukung istri hamil dan menyusui sangat dianjurkan
        </p>
      </div>
      <img
        src="/mental catin.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Perlu Diperhatikan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/rencana hamil.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PENTINGNYA MERENCANAKAN KEHAMILAN YANG SEHAT</h2>
        <p>
Kehamilan yang sehat dimulai sejak sebelum pembuahan. Oleh karena itu, calon pengantin perlu memahami pentingnya merencanakan kehamilan agar ibu dan bayi nantinya berada dalam kondisi optimal. Kehamilan ideal terjadi pada usia 20–35 tahun dengan jarak antar kehamilan minimal dua tahun. Jumlah anak juga sebaiknya tidak lebih dari tiga untuk menjamin kecukupan gizi, perawatan, dan kualitas hidup anak-anak
.</p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Perlu Diperhatikan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PEMENUHAN GIZI SEJAK SEBELUM HAMIL</h2>
        <p>
Asupan gizi yang baik harus dipenuhi sejak masa sebelum hamil, saat kehamilan, hingga anak berusia dua tahun (masa 1000 hari pertama kehidupan). Kekurangan gizi pada masa ini berisiko menimbulkan stunting, keterlambatan perkembangan, penyakit tidak menular, hingga menurunnya kecerdasan anak. Oleh karena itu, calon pengantin harus memperhatikan pola makan seimbang, mengonsumsi makanan bergizi, serta suplemen seperti asam folat dan zat besi jika diperlukan
        </p>
      </div>
      <img
        src="/gizi catin.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Perlu Diperhatikan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/bahaya bumil.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">MENGHINDARI KEHAMILAN RESIKO TINGGI</h2>
        <p>
Calon pengantin harus memahami bahwa kehamilan pada usia kurang dari 20 tahun atau lebih dari 35 tahun, jarak kehamilan kurang dari 2 tahun, serta kondisi medis tertentu seperti anemia, hipertensi, atau riwayat kehamilan bermasalah termasuk dalam kategori berisiko tinggi. Oleh karena itu, diperlukan edukasi dan pendampingan dari tenaga kesehatan agar kehamilan dapat direncanakan dengan aman.
       </p>
      </div>
    </div>
  </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const daftarTopik = [
  'Perlu Diperhatikan',
]

const selectedTopik = ref('')
</script>

<style scoped>
.flex-shrink-0 {
  flex-shrink: 0;
}
.sticky {
  position: sticky;
  top: 0; /* Menjaga topbar tetap di atas */
  z-index: 1000; /* Pastikan di atas elemen lain */
}
</style>
