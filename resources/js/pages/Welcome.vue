<script setup lang="ts">
import { onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import ImageSlider from '../../../public/ImageSlider.vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import News from '../components/News.vue';
import LayananKB from './layanankb/index.vue';

import { Users, HeartPulse, Baby, UserPlus,} from 'lucide-vue-next';
import AppFooter from '@/components/AppFooter.vue';
import { ref } from 'vue';

const props = defineProps<{
  totalPerKategori: number;
  totalStunting: number;
  totalPerkembangan: number;
  persentasebaduta: number;
  persentasebumil: number;
  news: any[];
}>();

const totalPerKategori = ref(props.totalPerKategori);
const totalStunting = ref(props.totalStunting);
const totalPerkembangan = ref(props.totalPerkembangan);
const persentasebaduta = ref(props.persentasebaduta);
const persentasebumil = ref(props.persentasebumil);

const countUp = (ref: { value: number }, targetValue: number) => {
  const duration = 1000; // Duration of the animation in milliseconds
  const steps = 100; // Number of steps for the animation
  const interval = duration / steps; // Time per step

  for (let i = 0; i <= steps; i++) {
    setTimeout(() => {
      ref.value = Math.round((targetValue * i) / steps);
    }, i * interval);
  }
};

const animateNumbers = () => {
  countUp(totalPerKategori, props.totalPerKategori);
  countUp(totalStunting, props.totalStunting);
  countUp(totalPerkembangan, props.totalPerkembangan);
  countUp(persentasebaduta, props.persentasebaduta);
  countUp(persentasebumil, props.persentasebumil);
};

onMounted(() => {
  const mapContainer = document.getElementById('map');
  
  if (mapContainer) {
    const map = L.map(mapContainer, {
      center: [-4.0296878, 119.6320417],
      zoom: 17,
      zoomControl: false,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([-4.0296878, 119.6320417]).addTo(map)
      .bindPopup('Jl. Jenderal Sudirman No.107, Cappa Galung, Kec. Bacukiki Barat, Kota Parepare, Sulawesi Selatan 91125')
      .openPopup();

    setTimeout(() => {
      map.invalidateSize();
    }, 500);
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateNumbers();
        observer.unobserve(entry.target); // Stop observing after animation
      }
    });
  });

  document.querySelectorAll('.card').forEach(card => {
    observer.observe(card);
  });
});

</script>

<template>
  <Head title="Home" />

  <div class="flex min-h-screen flex-col bg-white p-0 text-[#1b1b18] transition-all duration-500">
    <!-- Header -->
    <header class="bg-white w-full p-2 flex items-center justify-between fixed top-0 left-0 right-0 z-10 shadow-lg transform transition-all duration-300 hover:shadow-xl">
      <div>
        <a href="/">
          <img src="/logo.png" alt="Logo" class="w-10 h-auto" />
        </a>
      </div>

      <div class="flex-1 flex justify-center">
        <marquee behavior="scroll" direction="left" class="text-[#071556] text-sm text-lg">
          Dinas Pengendalian Penduduk dan Keluarga Berencana (DPPKB) Pemerintah Kota Parepare
        </marquee>
      </div>

      <nav class="flex items-center gap-3">
        <Link
          :href="route('login')"
          class="inline-block rounded-[18px] border border-transparent px-8 py-1 text-xs leading-normal text-white bg-[#071556] hover:bg-[#071556] transition duration-300 border border-[#071556]"
        >
          Masuk
        </Link>
      </nav>
    </header>

    <div class="mt-[55px] w-full">
      <main class="w-full">
        <ImageSlider />

<div class="w-full responsive-bg py-10 md:py-40 bg-gray-200" style="background-image: url('/keluarga1.png');">
  <div class="flex flex-col md:flex-row items-start max-w-7xl m-auto px-4 gap-8">
    
<!-- Keterangan Teks -->
<div class="flex-1 text-left p-3">
  <h2 class="text-2xl font-bold mb-2 text-[#071556]">Sistem Pencegahan Stunting (Si Pasti)</h2>
  <p class="text-[#071556] text-base text-justify">
    Sistem Pencegahan Stunting (Si Pasti) merupakan inovasi dari DPPKB Kota Parepare yang bertujuan untuk menurunkan angka stunting melalui pendekatan terintegrasi dan berbasis data. Si Pasti dirancang untuk memantau pertumbuhan dan perkembangan ibu hamil serta balita, mendeteksi secara dini faktor risiko stunting, dan mempercepat intervensi yang diperlukan. Melalui kolaborasi lintas sektor dan pemanfaatan teknologi, sistem ini mendukung upaya pemerintah dalam menciptakan generasi yang sehat, cerdas, dan bebas stunting di Kota Parepare.
  </p>
</div>

<!-- Grid Card -->
<div class="p-4">
  <div class="grid grid-cols-2 gap-4 w-full">

    <!-- Total Penduduk -->
    <div ref="totalPerKategoriRef" class="card w-full">
      <div class="bg-white rounded-xl text-[#071556] p-4 h-full min-h-[120px] flex flex-row justify-start items-center shadow-md hover:scale-105 transition-transform duration-300 border border-[#071556]">
        <Users class="w-12 h-12 mr-4 text-[#071556]" />
        <div class="flex flex-col justify-center">
          <div class="text-xl sm:text-2xl font-bold">{{ totalPerKategori }} <span class="text-base sm:text-xl">Total</span></div>
          <div class="text-xs sm:text-sm mt-1">Penduduk</div>
        </div>
      </div>
    </div>

    <!-- Terapi -->
    <div ref="totalPerkembanganRef" class="card w-full">
      <div class="bg-white rounded-xl text-[#071556] p-4 h-full min-h-[120px] flex flex-row justify-start items-center shadow-md hover:scale-105 transition-transform duration-300 border border-[#071556]">
        <HeartPulse class="w-12 h-12 mr-4 text-[#071556]" />
        <div class="flex flex-col justify-center">
          <div class="text-xl sm:text-2xl font-bold">{{ totalPerkembangan }} <span class="text-base sm:text-xl">Orang</span></div>
          <div class="text-xs sm:text-sm mt-1">Mendapat Terapi</div>
        </div>
      </div>
    </div>

    <!-- Baduta Stunting -->
    <div ref="persentasebadutaRef" class="card w-full">
      <div class="bg-white rounded-xl text-[#071556] p-4 h-full min-h-[120px] flex flex-row justify-start items-center shadow-md hover:scale-105 transition-transform duration-300 border border-[#071556]">
        <Baby class="w-12 h-12 mr-4 text-[#071556]" />
        <div class="flex flex-col justify-center">
          <div class="text-xl sm:text-2xl font-bold">{{ persentasebaduta }} <span class="text-base sm:text-xl">Orang</span></div>
          <div class="text-xs sm:text-sm mt-1">Baduta Stunting</div>
        </div>
      </div>
    </div>

    <!-- Bumil Berisiko -->
    <div ref="persentasebumilRef" class="card w-full">
      <div class="bg-white rounded-xl text-[#071556] p-4 h-full min-h-[120px] flex flex-row justify-start items-center shadow-md hover:scale-105 transition-transform duration-300 border border-[#071556]">
        <UserPlus class="w-12 h-12 mr-4 text-[#071556]" />
        <div class="flex flex-col justify-center">
          <div class="text-xl sm:text-2xl font-bold">{{ persentasebumil }} <span class="text-base sm:text-xl">Orang</span></div>
          <div class="text-xs sm:text-sm mt-1">Bumil Berisiko</div>
        </div>
      </div>
    </div>

  </div>
</div>
  </div>
</div>





        <section class="w-full">
  <div class="max-w-full mx-auto px-5">
    <div class="flex items-center justify-center mb-5">
      <h2 class="text-2xl font-bold mx-3 mt-20 mb-5 text-[#071556]">EDUKASI</h2>
    </div>

            <div class="grid grid-cols-2 pb-10 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-20">
      <Link href="/Edukasi/Baduta" class="block group">
        <div class="bg-white rounded-xl py-8 shadow-md border border-blue-200 p-2 flex flex-col items-center text-center transition-transform duration-300 transform hover:scale-105 hover:shadow-lg h-full">
          <Baby class="w-8 h-8 mb-1 text-[#071556] group-hover:text-blue-500 transition-colors duration-300" />
          <h4 class="text-blue-900 font-semibold text-sm mb-1">BADUTA</h4>
          <p class="text-xs text-gray-700">Perawatan anak usia bawah dua tahun untuk cegah stunting.</p>
        </div>
      </Link>

      <Link href="/Edukasi/Catin" class="block group">
        <div class="bg-white rounded-xl py-8 shadow-md border border-blue-200 p-2 flex flex-col items-center text-center transition-transform duration-300 transform hover:scale-105 hover:shadow-lg h-full">
          <Users class="w-8 h-8 mb-1 text-[#071556] group-hover:text-blue-500 transition-colors duration-300" />
          <h4 class="text-blue-900 font-semibold text-sm mb-1">CATIN</h4>
          <p class="text-xs text-gray-700">Edukasi kesehatan reproduksi <br />untuk calon pengantin.</p>
        </div>
      </Link>

      <Link href="/Edukasi/Pasper" class="block group">
        <div class="bg-white rounded-xl py-8 shadow-md border border-blue-200 p-2 flex flex-col items-center text-center transition-transform duration-300 transform hover:scale-105 hover:shadow-lg h-full">
          <Baby class="w-8 h-8 mb-1 text-[#071556] group-hover:text-blue-500 transition-colors duration-300" />
          <h4 class="text-blue-900 font-semibold text-sm mb-1">PASCA PERSALINAN</h4>
          <p class="text-xs text-gray-700">Pentingnya asupan gizi seimbang <br />untuk ibu & bayi.</p>
        </div>
      </Link>

      <Link href="/Edukasi/Bumil" class="block group">
        <div class="bg-white rounded-xl py-8 shadow-md border border-blue-200 p-2 flex flex-col items-center text-center transition-transform duration-300 transform hover:scale-105 hover:shadow-lg h-full">
          <HeartPulse class="w-8 h-8 mb-1 text-[#071556] group-hover:text-blue-500 transition-colors duration-300" />
          <h4 class="text-blue-900 font-semibold text-sm mb-1">IBU HAMIL</h4>
          <p class="text-xs text-gray-700">Cegah risiko pernikahan dini dan jaga kesehatan bumil.</p>
        </div>
      </Link>
    </div>
  </div>
</section>


        <LayananKB />

        
        
        <News :items="props.news" />
      </main>
      <AppFooter 
        phoneNumber="123456789"
        address="Jl. Jenderal Sudirman 
        No.107 91125 Parepare Sulawesi"
        instagramHandle="@dppkbkotaparepare"
        instagramUrl="https://www.instagram.com/dppkbkotaparepare/"
        facebookHandle="@dppkbkotaparepare"
        facebookUrl="https://www.facebook.com/customfb"
        companyName="Tim DPPKB ITH"
        :mapCenter="{lat:-4.029664475074871, lng:119.63201590674647} "
        mapApiKey="YOUR_GOOGLE_MAPS_API_KEY"
      />
    </div>
  </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

body {
  margin: 0; /* Remove default body margin */
  font-family: 'Poppins', sans-serif; /* Set font family */
}

.flex {
  margin: 0; /* Remove margins for flex containers */
}

.animate-fade-in {
  animation: fadeIn 1s ease-in;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.animate-slide-up {
  animation: slideUp 0.5s ease-in-out;
}

@keyframes slideUp {
  from {
    transform: translateY(20px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

#app {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

.responsive-bg {
  background-image: url('/keluarga1.png'); /* Gambar latar belakang */
  background-size: cover; /* Mengisi area */
  background-position: bottom; /* Memastikan gambar berada di bawah */
  height: 100vh; /* Tinggi elemen */
}

@media (max-width: 768px) {
  .responsive-bg {
    background-size: contain; /* Menampilkan gambar utuh di tampilan kecil */
    height: auto; /* Mengubah tinggi agar lebih fleksibel */
    background-repeat: no-repeat; /* Mencegah pengulangan gambar */
  }
}

</style>