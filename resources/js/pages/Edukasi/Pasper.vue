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
      src="/tampilan pasper.png"
      class="w-200 h-auto transition-transform duration-200 hover:scale-105"
    />
   <p class="text-[#37347E] font-semibold text-2xl">PASCA MELAHIRKAN</p>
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
        src="/melahirkan.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG AKAN DIALAMI</h2>
        <p>
          Masa pemulihan ibu setelah hamil dan melahirkan merupakan periode penting di mana ibu mengalami banyak perubahan fisik, hormonal, dan emosional. Salah satu aspek yang signifikan adalah keluarnya kolostrum, yang merupakan ASI pertama, dengan jumlah sekitar 5-10 ml pada hari pertama kelahiran. Seiring berjalannya waktu dan semakin seringnya ibu menyusui bayinya, jumlah ASI akan semakin meningkat dari hari ke hari, mendukung kebutuhan nutrisi bayi yang baru lahir.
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
        <h2 class="text-3xl font-bold mb-4">YANG HARUS DI LAKUKAN</h2>
        <p>
Ibu dan bayi perlu melakukan pemeriksaan ke fasilitas pelayanan kesehatan setidaknya empat kali setelah melahirkan: sekali dalam 6–48 jam, sekali pada 3–7 hari, sekali pada 8–28 hari, dan sekali untuk ibu saja pada 29–42 hari. Penting bagi ibu untuk mengonsumsi Tablet Tambah Darah (TTD) guna mencegah kekurangan darah (anemia) dan mengenali tanda bahaya setelah melahirkan. Jika dalam dua minggu setelah melahirkan ibu merasa mudah murung, sedih, atau mengalami gejala gangguan jiwa lainnya, segera periksa ke fasilitas kesehatan. Selain itu, ibu disarankan untuk makan lebih banyak dan lebih sering, dengan 3 kali makanan utama dan 1-2 kali kudapan, serta mengonsumsi makanan beragam yang mencakup makanan pokok, lauk pauk, sayur, dan buah. Jika mengalami masalah dalam menyusui, segera temui tenaga kesehatan atau konselor menyusui. Dukungan dari ayah dan keluarga juga sangat penting, termasuk berbagi peran dalam pengasuhan dan membantu ibu merawat bayi, seperti dengan memijat punggung ibu secara lembut.
        </p>
      </div>
      <img
        src="/periksa bayi.png"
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
        src="/dilakukan melahirkan.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">MENGAPA HARUS DI LAKUKAN</h2>
        <p>
          Untuk memantau kesehatan ibu hingga 42 hari setelah melahirkan, penting untuk memeriksa adanya infeksi, perdarahan, atau masalah kesehatan lainnya. Selain itu, memenuhi kebutuhan makan ibu sangat penting agar ia dapat memberikan ASI secara optimal kepada bayinya.
        </p>
      </div>
    </div>
  </div>

  <!-- Bahaya dan Larangan -->
  <div
    v-if="selectedTopik === 'Bahaya dan Larangan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/laranagan pasper.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">TANDA BAHAYA PADA IBU SETALAH MELAHIRKAN</h2>
        <p>
          Tanda bahaya yang perlu diwaspadai setelah melahirkan meliputi demam yang berlangsung lebih dari dua hari, serta kondisi ibu yang terlihat sedih, murung, dan menangis tanpa sebab, yang bisa mengindikasikan depresi. Ibu juga harus waspada terhadap nyeri ulu hati, mual, muntah, sakit kepala, pandangan kabur, serta kejang, baik dengan atau tanpa bengkak pada kaki, tangan, dan wajah. Selain itu, keluarnya cairan berbau dari jalan lahir, pembengkakan dan kemerahan pada payudara yang disertai rasa sakit, serta perdarahan lewat jalan lahir merupakan gejala serius yang memerlukan perhatian medis segera.
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Bahaya dan Larangan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">HAL-HAL YANG TIDAK BOLEH DILAKUKAN IBU SETELAH MELAHIRKAN</h2>
        <p>
          Beberapa praktik yang sebaiknya dihindari setelah melahirkan antara lain membersihkan payudara dengan alkohol, povidon iodine, obat merah, atau sabun, karena dapat tertelan oleh bayi. Mengikat perut terlalu kencang juga tidak dianjurkan. Selain itu, buanglah kolostrum yang pertama keluar, karena sangat berguna untuk kekebalan tubuh bayi. Latihan fisik dalam posisi telungkup perlu dilakukan dengan hati-hati, dan menempelkan daun-daunan pada kemaluan sebaiknya dihindari, karena dapat menimbulkan infeksi.
        </p>
      </div>
      <img
        src="/bahaya pasper.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <!-- Depresi Setelah Melahirkan -->
  <div
    v-if="selectedTopik === 'Depresi Setelah Melahirkan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/baby blues.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">BABY BLUES</h2>
        <p>
          Gejala gangguan kesehatan mental setelah melahirkan dapat terjadi dalam dua minggu pertama, dengan tanda-tanda seperti mudah tersinggung, perubahan perasaan dan perilaku yang tidak sesuai, gangguan tidur, berhalusinasi, serta mengalami waham atau delusi. Sementara itu, gejala depresi pasca-melahirkan sering muncul sekitar empat minggu setelah melahirkan dan berlangsung setidaknya selama dua minggu. Tanda-tandanya meliputi perasaan sangat sedih, tertekan, sulit berkonsentrasi, gangguan tidur, perubahan selera makan, mudah marah, merasa lelah, tidak bergairah melakukan aktivitas sehari-hari, serta perasaan bersalah dan khawatir tidak bisa menjadi ibu yang baik. Dalam kondisi parah, ada pikiran untuk melukai diri sendiri atau bayinya dan merasa menderita akibat gejala yang dialami.
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Depresi Setelah Melahirkan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PENCEGAHAN</h2>
        <p>
          Ibu hamil dan setelah melahirkan, bersama dengan keluarganya, perlu mengenali dan memahami tanda-tanda masalah kesehatan jiwa. Selama kehamilan, penting untuk melakukan kontrol secara teratur ke bidan atau dokter sesuai jadwal. Mengonsumsi makanan sehat dan bergizi, termasuk vitamin, juga sangat dianjurkan. Deteksi dini faktor risiko pada ibu hamil atau pasca-melahirkan harus dilakukan, serta mendapatkan dukungan dan perhatian dari suami, keluarga, dan teman selama masa kehamilan dan setelah melahirkan untuk menjaga kesehatan mental dan fisik.
        </p>
      </div>
      <img
        src="/dilakukan melahirkan.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Depresi Setelah Melahirkan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/peran orangtua.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PENAGANAN</h2>
        <p>
          Penanganan masalah kesehatan jiwa pasca-melahirkan melibatkan dukungan keluarga, terutama dari suami, agar perhatian tidak hanya terfokus pada bayi. Penting juga ada yang membantu mengasuh bayi dan mengajak ibu untuk bicara mengenai perasaannya. Program kunjungan rumah oleh tenaga kesehatan dapat memberikan dukungan tambahan, sementara konseling dengan tenaga kesehatan membantu ibu mengatasi permasalahan yang dihadapi. Dalam beberapa kasus, terapi dengan obat-obatan mungkin diperlukan untuk mendukung pemulihan ibu.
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
  'Bahaya dan Larangan',
  'Depresi Setelah Melahirkan',
  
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
