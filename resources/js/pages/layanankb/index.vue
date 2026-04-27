<template>
  <div
    class="kb-services bg-[#071556] text-white w-full py-5 px-4 pt-10"
  >
    <h1 class="text-2xl font-bold mx-3 mt-10 mb-5 text-center">LAYANAN KB DPPKB</h1>

    <!-- MKJP -->
    <section class="mb-12">
      <h2 class="text-sm font-semibold mb-4 text-center sm:text-xl">
        Metode Kontrasepsi Jangka Panjang (MKJP)
      </h2>
      <p class="text-gray-300 text-sm sm:text-base text-center mb-5 max-w-3xl mx-auto">
        Metode kontrasepsi jangka panjang adalah metode efektif dan efisien untuk mencegah
        kehamilan dalam jangka waktu lama, baik yang dapat dikembalikan maupun permanen.
      </p>

      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-5 gap-6 max-w-7xl mx-auto">
        <div
          v-for="(item, index) in mkjpList"
          :key="'mkjp-' + index"
          class="bg-white text-blue-700 rounded-xl p-4 text-center shadow card"
        >
          <div class="text-4xl mb-2">{{ item.icon }}</div>
          <h3 class="font-bold text-sm sm:text-lg mb-1">{{ item.title }}</h3>
          <p class="text-xs text-blue-800">{{ item.desc }}</p>
        </div>
      </div>
    </section>

    <!-- Non MKJP -->
    <section class="mb-12">
      <h2 class="text-xl font-semibold mb-3 text-center">Non MKJP</h2>
      <p class="text-gray-300 text-sm sm:text-base text-center mb-6 max-w-3xl mx-auto">
        Metode kontrasepsi non-MKJP adalah metode sementara untuk mencegah kehamilan yang
        perlu digunakan secara rutin.
      </p>
      <div class="flex justify-center">
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-6">
          <div
            v-for="(item, index) in nonMkjpList"
            :key="'nonmkjp-' + index"
            class="bg-white text-blue-700 rounded-xl p-4 text-center shadow card"
          >
            <div class="text-4xl mb-2">{{ item.icon }}</div>
            <h3 class="font-bold text-sm sm:text-lg mb-1">{{ item.title }}</h3>
            <p class="text-xs text-blue-800">{{ item.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Tombol WA -->
    <div class="flex justify-center pt-4 border-t border-gray-500 mt-10">
  <button
    @click="showPopup = true"
    class="flex items-center gap-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 px-10 py-3 rounded-full text-white font-semibold shadow-lg transition duration-300"
  >
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 32 32" fill="currentColor">
      <path d="M16 .394c-8.837 0-16 6.58-16 14.7 0 3.222 1.053 6.217 2.848 8.678L0 32l8.468-2.721c2.236 1.097 4.776 1.716 7.532 1.716 8.837 0 16-6.58 16-14.7s-7.163-14.7-16-14.7zm0 26.699c-2.336 0-4.503-.644-6.342-1.759l-.454-.273-5.026 1.614 1.63-4.891-.295-.476c-1.479-2.386-2.192-4.877-2.192-7.488 0-6.82 5.848-12.383 13.052-12.383 7.204 0 13.052 5.563 13.052 12.383 0 6.82-5.848 12.384-13.052 12.384zm7.218-9.3c-.396-.198-2.343-1.156-2.705-1.289-.362-.132-.626-.198-.89.199s-1.018 1.288-1.248 1.556c-.229.265-.458.298-.854.099s-1.664-.611-3.168-1.95c-1.171-1.043-1.957-2.34-2.186-2.736-.229-.398-.024-.611.174-.81.179-.178.396-.464.595-.696.198-.229.264-.398.396-.663.132-.264.066-.497-.033-.696s-.89-2.14-1.219-2.936c-.322-.775-.65-.666-.89-.677-.229-.009-.497-.011-.765-.011s-.696.1-1.06.497c-.362.398-1.38 1.345-1.38 3.276s1.413 3.788 1.611 4.046c.198.264 2.707 4.137 6.555 5.805.916.395 1.63.631 2.186.81.917.293 1.751.252 2.412.153.736-.11 2.343-.955 2.672-1.876.33-.922.33-1.711.229-1.876-.1-.165-.363-.263-.76-.462z"/>
    </svg>
    Dapatkan Layanan
  </button>
</div>

    <!-- Popup WA -->
    <transition name="fade">
  <div v-if="showPopup" class="fixed inset-0 flex items-center justify-center z-50">
    <div
      class="fixed inset-0 backdrop-blur-md bg-black/30"
      @click="showPopup = false"
    ></div>
    <div
      class="relative bg-white rounded-2xl p-8 w-80 max-w-full shadow-2xl z-10 text-center"
    >
      <h3 class="text-xl font-bold mb-5 text-gray-900">Pilih Nomor WhatsApp</h3>
      <ul>
        <li
          v-for="(item, index) in whatsappNumbers"
          :key="index"
          class="mb-4"
        >
         <button
  @click="openWhatsApp(item)"
  class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white py-2 px-4 rounded-lg font-medium transition flex items-center gap-3"
>
  <!-- Icon WhatsApp di kiri -->
  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 32 32" fill="currentColor">
    <path d="M16 .394c-8.837 0-16 6.58-16 14.7 0 3.222 1.053 6.217 2.848 8.678L0 32l8.468-2.721c2.236 1.097 4.776 1.716 7.532 1.716 8.837 0 16-6.58 16-14.7s-7.163-14.7-16-14.7zm0 26.699c-2.336 0-4.503-.644-6.342-1.759l-.454-.273-5.026 1.614 1.63-4.891-.295-.476c-1.479-2.386-2.192-4.877-2.192-7.488 0-6.82 5.848-12.383 13.052-12.383 7.204 0 13.052 5.563 13.052 12.383 0 6.82-5.848 12.384-13.052 12.384zm7.218-9.3c-.396-.198-2.343-1.156-2.705-1.289-.362-.132-.626-.198-.89.199s-1.018 1.288-1.248 1.556c-.229.265-.458.298-.854.099s-1.664-.611-3.168-1.95c-1.171-1.043-1.957-2.34-2.186-2.736-.229-.398-.024-.611.174-.81.179-.178.396-.464.595-.696.198-.229.264-.398.396-.663.132-.264.066-.497-.033-.696s-.89-2.14-1.219-2.936c-.322-.775-.65-.666-.89-.677-.229-.009-.497-.011-.765-.011s-.696.1-1.06.497c-.362.398-1.38 1.345-1.38 3.276s1.413 3.788 1.611 4.046c.198.264 2.707 4.137 6.555 5.805.916.395 1.63.631 2.186.81.917.293 1.751.252 2.412.153.736-.11 2.343-.955 2.672-1.876.33-.922.33-1.711.229-1.876-.1-.165-.363-.263-.76-.462z"/>
  </svg>
  <!-- Nama dan nomor -->
  <div class="text-left">
    <div class="text-sm font-bold">{{ item.name }}</div>
    <div class="text-xs">{{ item.display }}</div>
  </div>
</button>

        </li>
      </ul>
      <button
        @click="showPopup = false"
        class="mt-4 text-gray-600 hover:text-gray-900 underline font-semibold"
      >
        Batal
      </button>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const showPopup = ref(false)

const whatsappNumbers = [
  {
    name: 'Bu Astuti Rauf',
    display: '+62 811-4219-090',
    number: '628114219090',
  },
  {
    name: 'Bu Fadhillah',
    display: '+62 823-1902-0202',
    number: '6282319020202',
  },
  {
    name: 'Bu Nursia B',
    display: '+62 853-4225-1696',
    number: '6285342251696',
  },
]

const openWhatsApp = (item) => {
  if (!item.number) {
    alert('Nomor WhatsApp tidak tersedia!')
    return
  }
  const message = encodeURIComponent('Halo Bu, saya ingin bertanya tentang layanan KB')
  const url = `https://wa.me/${item.number}?text=${message}`
  window.open(url, '_blank')
}

const mkjpList = [
  {
    title: 'Implan',
    desc: 'Batang kecil ditanam di bawah kulit lengan untuk cegah kehamilan hingga 3–5 tahun.',
    icon: '🧪',
  },
  {
    title: 'IUD',
    desc: 'Alat kontrasepsi berbentuk T yang dipasang di rahim untuk cegah kehamilan hingga 10 tahun.',
    icon: '🧬',
  },
  {
    title: 'MOW',
    desc: 'Metode Operasi Wanita (tubektomi), kontrasepsi permanen dengan pemotongan saluran tuba.',
    icon: '🩺',
  },
  {
    title: 'MOP',
    desc: 'Metode Operasi Pria (vasektomi), prosedur permanen mencegah keluarnya sperma.',
    icon: '🧑‍⚕️',
  },
  {
    title: 'Cabut Implan',
    desc: 'Prosedur medis untuk melepas implan KB setelah masa pakai selesai atau atas permintaan.',
    icon: '🪡',
  },
]

const nonMkjpList = [
  {
    title: 'Kondom',
    desc: 'Alat pelindung berbahan lateks yang digunakan saat hubungan seksual untuk mencegah kehamilan dan IMS.',
    icon: '🛡️',
  },
  {
    title: 'Pil',
    desc: 'Pil KB diminum setiap hari dan mengandung hormon untuk mencegah ovulasi dan kehamilan.',
    icon: '💊',
  },
  {
    title: 'Suntik',
    desc: 'Suntikan hormon KB yang diberikan tiap 1 atau 3 bulan untuk mencegah kehamilan.',
    icon: '💉',
  },
]
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Mengatur tinggi dan lebar kartu */
.card {
  height: 200px; /* Tinggi kartu */
  width: 200px; /* Lebar kartu */
}

/* Jarak antar kartu */
.grid > div {
  margin: 0 auto; /* Menjaga kartu tetap terpusat */
}

/* Efek hover untuk card */
.grid > div {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  will-change: transform;
}
.grid > div:hover {
  transform: translateY(-8px) scale(1.05);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
  cursor: pointer;
}

/* Responsif */
@media (max-width: 640px) {
  .grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center; /* Center items in the container */
  }
  .grid > div {
    flex: 0 1 45%; /* Set width for responsive cards */
    max-width: 200px; /* Set a max width for cards */
    margin: 5px; /* Margin for spacing */
  }

  /* Center the last card if odd */
  .grid > div:nth-child(odd) {
    margin-left: auto;
    margin-right: auto;
  }
}
</style>