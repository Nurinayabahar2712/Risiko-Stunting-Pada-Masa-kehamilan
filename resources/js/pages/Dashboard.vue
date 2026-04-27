<script setup lang="ts">
import Mapsebaran from './Mapsebaran.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage } from '@inertiajs/vue3';
import BarChart from '@/components/ui/BarChart.vue';
import BarChart2 from '@/components/ui/BarChart2.vue';
import LineChart from '@/components/ui/LineChart.vue';
import BarChartTPK from '@/components/ui/BarChartTPK.vue';
import BarChart2TPK from '@/components/ui/BarChart2TPK.vue';
import LineChartTPK from '@/components/ui/LineChartTPK.vue';
import TrendKasus from '@/components/ui/TrendKasusKecamatan.vue';
import { UsersIcon, ChartBarIcon, UserIcon, IdentificationIcon, PresentationChartBarIcon } from '@heroicons/vue/24/outline';

import { ref } from 'vue';
import { Inertia, type PageProps as InertiaPageProps } from '@inertiajs/inertia';

import { router } from "@inertiajs/vue3";

const goToDetail = () => {
  router.visit("/tren-stunting");
};

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Beranda', href: '/dashboard' },
];

const showModalBantuan = ref(false);
const showModalGrafik = ref(false);

const page = usePage<InertiaPageProps>();
const user = (page.props as any).auth.user;
const isAdmin = user.role === 'admin';
const isTPK = user.role === 'TPK';
const isSuperadmin = user.role === 'superadmin';

const props = defineProps<{
  totalPerKategori?: number;
  totalStunting?: number;
  totalPerkembangan?: number;
  persentasebaduta?: number;
  persentasebumil?: number;
  adminGenderCount?: {
      Laki: number;
      Perempuan: number;
    };
  tpkData?: {
    penduduk: number;
    baduta: number;
    bumil: number;
    stuntingTotalTPK: number;
    pasper: number;
    genderCount: {
      Laki: number;
      Perempuan: number;
    };
  };
}>();

const judul = ref('');
const deskripsi = ref('');
const pageTitle = isSuperadmin ? 'Dashboard Superadmin' : isAdmin ? 'Dashboard Admin' : 'Dashboard TPK';

function submitBantuan() {
  Inertia.post('/bantuan/request', {
    judul: judul.value,
    deskripsi: deskripsi.value,
  }, {
    onSuccess: () => {
      alert('Permintaan bantuan berhasil dikirim');
      judul.value = '';
      deskripsi.value = '';
      showModalBantuan.value = false;
    }
  });
}
</script>

<template>
  <Head :title="pageTitle">
    <meta name="csrf-token" content="{{ csrf_token() }}">
  </Head>
  <AppLayout :breadcrumbs="breadcrumbs">

    <!-- Admin & Superadmin View -->
    <template v-if="isSuperadmin || isAdmin">
      <div class="mt-4 mr-2 ml-2">
        <div class="flex gap-4 flex-wrap">
          <!-- Cards -->
          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32">
            <UsersIcon class="w-8 h-8 mr-3 text-white" />
            <div class="flex flex-col flex-1">
              <div class="text-2xl font-bold text-center">{{ props.totalPerKategori }}</div>
              <div class="text-xs mt-1 text-center">Total Penduduk</div>
            </div>
          </div>

          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32"> 
            <ChartBarIcon class="w-8 h-8 mr-3 text-white" />
            <div class="flex flex-col flex-1">
              <div class="text-2xl font-bold text-center">{{ props.totalStunting }}</div>
              <div class="text-xs mt-1 text-center" >Total Stunting</div>
            </div>
          </div>

          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32">
            <UserIcon class="w-8 h-8 mr-3 text-white" />
            <div class="flex flex-col flex-1">
              <div class="text-2xl font-bold text-center">{{ props.totalPerkembangan }}</div>
              <div class="text-xs mt-1 text-center">Baduta Dapat Terapi</div>
            </div>
          </div>

          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32">
            <IdentificationIcon class="w-8 h-8 mr-3 text-white" />
            <div class="flex flex-col flex-1">
              <div class="text-2xl font-bold text-center">{{ props.persentasebaduta }}</div>
              <div class="text-xs mt-1 text-center">Baduta Terkena Stunting</div>
            </div>
          </div>

          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32">
            <PresentationChartBarIcon class="w-8 h-8 mr-3 text-white" />
            <div class="flex flex-col flex-1">
              <div class="text-2xl font-bold text-center">{{ props.persentasebumil }}</div>
              <div class="text-xs mt-1 text-center">Bumil Terkena Stunting</div>
            </div>
          </div>
        </div>

        <div class="my-4 mx-2 grid grid-cols-1 md:grid-cols-2 gap-4 py-4"
        >
          
          <!-- Kolom Kiri -->
          <div class="rounded-xl overflow-hidden border border-[#071556] p-4 bg-white">
            <h1 class="font-semibold text-center text-2xl text-[#071556] mb-3">
              Pesebaran Stunting
            </h1>
            <div class="flex justify-center items-center rounded-b-xl overflow-hidden p-4 bg-white">
              <Mapsebaran />
            </div>
          </div>

          <!-- Kolom Kanan -->
          <div class="rounded-xl overflow-hidden border border-[#071556] p-4 bg-white">
            <h1 class="font-semibold text-center text-2xl text-[#071556] mb-3">
              Trend Jumlah Kasus Stunting
            </h1>
            <div
              class="p-4 cursor-pointer hover:bg-gray-50 transition"
              @click="goToDetail"
            >
              <TrendKasus />
            </div>
          </div>

        </div>

        <div class="ml-3 mr-3 grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
          <div class="rounded-xl shadow-sm border border-[#071556]">
            <h1 class="text-center text-[13px] text-white text-lg font-semibold bg-[#071556] px-4 py-2 rounded-t-xl">
              JUMLAH KATEGORI TIAP KECAMATAN
            </h1>
            <div class="bg-white rounded-b-xl p-4 h-[300px] flex items-center justify-center">
              <BarChart style="width: 100%; height: 100%;" />
            </div>
          </div>

          <div class="rounded-xl shadow-sm border border-[#071556]">
            <h1 class="text-[13px] text-center text-white text-lg font-semibold bg-[#071556] px-4 py-2 rounded-t-xl">
              LAJU PERKEMBANGAN STUNTING
            </h1>
            <div class="bg-white rounded-b-xl p-4 h-[300px] flex items-center justify-center">
              <LineChart style="width: 100%; height: 100%;" />
            </div>
          </div>

          <div class="rounded-xl shadow-sm border border-[#071556] cursor-pointer" @click="showModalGrafik = true">
            <h1 class="text-[11px] text-center text-white text-lg font-semibold bg-[#071556] px-4 py-2 rounded-t-xl">
              JUMLAH TERKENA DAN TIDAK TERKENA STUNTING
            </h1>
            <div class="bg-white rounded-b-xl p-4 h-[300px] flex items-center justify-center">
              <BarChart2 style="width: 100%; height: 100%;" />
            </div>
          </div>
        </div>
      </div>
    </template>

    <!-- TPK View -->
    <template v-if="isTPK">
      <div class="mt-4 mr-2 ml-2 mb-10">
        <div class="flex gap-4 flex-wrap">
          <!-- Total Penduduk -->
          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32">
            <UsersIcon class="w-8 h-8 mr-3 text-white" />
            <div class="flex flex-col flex-1">
              <div class="text-2xl font-bold text-center">{{ props.tpkData?.penduduk }}</div>
              <div class="text-xs mt-1 text-center">Total Penduduk</div>
            </div>
          </div>

          <!-- Total Stunting -->
          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32">
            <ChartBarIcon class="w-8 h-8 mr-3 text-white" />
            <div class="flex flex-col flex-1">
              <div class="text-2xl font-bold text-center">{{ props.tpkData?.stuntingTotalTPK }}</div>
              <div class="text-xs mt-1 text-center">Total Stunting</div>
            </div>
          </div>

          <!-- Baduta Dapat Terapi -->
          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32">
            <UserIcon class="w-8 h-8 mr-3 text-white" />
            <div class="flex flex-col flex-1">
              <div class="text-2xl font-bold text-center">{{ props.tpkData?.baduta }}</div>
              <div class="text-xs mt-1 text-center">Baduta Terkena Stunting</div>
            </div>
          </div>

          <!-- Bumil Terkena Stunting -->
          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32">
            <IdentificationIcon class="w-8 h-8 mr-3 text-white" />
            <div class="flex flex-col flex-1">
              <div class="text-2xl font-bold text-center">{{ props.tpkData?.bumil }}</div>
              <div class="text-xs mt-1 text-center">Bumil Terkena Stunting</div>
            </div>
          </div>

          <!-- Gender Distribution -->
          <div class="flex flex-1 min-w-[180px] items-center bg-[#071556] shadow-sm border rounded-xl px-4 py-3 text-white h-32 relative">
            <div class="flex items-center flex-1">
              <PresentationChartBarIcon class="w-8 h-8 mr-3 text-white" />
              <div class="flex flex-col flex-1">
                <div class="flex items-center mb-1">
                  <div class="text-2xl font-bold">{{ props.tpkData?.genderCount?.Laki || 0 }}</div>
                  <span class="text-xs ml-2">Laki-laki</span>
                </div>
                <div class="flex items-center mb-1">
                  <div class="text-2xl font-bold">{{ props.tpkData?.genderCount?.Perempuan || 0 }}</div>
                  <span class="text-xs ml-2">Perempuan</span>
                </div>
              </div>
            </div>
            <div class="text-xs text-center absolute bottom-2 left-1/2 transform -translate-x-1/2 mt-2 whitespace-nowrap">Distribusi Gender</div>
          </div>
        </div>
      </div>

     <!-- 3 Platter Horizontal di Bawah Maps -->
<div class=" ml-3 mr-3 grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">

  <!-- Platter 1 -->
  <div class="rounded-xl shadow-sm shadow-[#071556]  border-[#071556]">
    <h1 class="text-center text-[13px] text-white text-lg font-semibold bg-[#071556] px-4 py-2 rounded-t-xl">
      JUMLAH KATEGORI TIAP KECAMATAN
    </h1>
    <div class="bg-white rounded-b-xl p-4 h-[300px] flex items-center justify-center ">
      <BarChartTPK style="width: 100%; height: 100%;" />
    </div>
  </div>

  <!-- Platter 2 -->
  <div class="rounded-xl shadow-sm shadow-[#071556] border-[#071556]">
    <h1 class="text-[13px] text-center text-white text-lg font-semibold bg-[#071556] px-4 py-2 rounded-t-xl">
      PERKEMBANGAN BAYI STUNTING
    </h1>
    <div class="bg-white rounded-b-xl p-4 h-[300px] flex items-center justify-center">
      <LineChartTPK style="width: 100%; height: 100%;" />
    </div>
  </div>

  <!-- Platter 3 -->
  <div class="rounded-xl shadow-sm shadow-[#071556] border-[#071556]">
    <h1 class="text-[11px] text-center text-white text-lg font-semibold bg-[#071556] px-4 py-2 rounded-t-xl">
      JUMLAH TERKENA DAN TIDAK TERKENA STUNTING
    </h1>
    <div class="bg-white rounded-b-xl p-4 h-[300px] flex items-center justify-center">
      <BarChart2TPK style="width: 100%; height: 100%;" />
    </div>
  </div>
  </div>
      </template>


    <!-- Tombol Bantuan Floating, hanya tampil untuk TPK dan Admin -->
    <button
      v-if="isTPK || isAdmin"
      @click="showModalBantuan = true"
      class="fixed bottom-6 right-6 bg-[#071556] hover:bg-purple-700 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg transition-transform duration-300 hover:scale-110"
      title="Minta Bantuan"
      aria-label="Tombol Minta Bantuan"
    >
      <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 3.866-3.582 7-8 7a8.96 8.96 0 01-4.743-1.365L3 19l1.365-5.257A7.974 7.974 0 013 12c0-3.866 3.582-7 8-7s8 3.134 8 7z" />
      </svg>
    </button>

    <!-- Modal Bantuan -->
    <transition name="fade">
      <div
        v-if="showModalBantuan"
        class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center z-50"
      >
        <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4 relative text-center">
          <button @click="showModalBantuan = false" class="absolute top-2 right-2 text-gray-600 hover:text-black text-xl">&times;</button>
          <h2 class="text-xl font-semibold mb-4">Kirim Permintaan Bantuan</h2>
          <form @submit.prevent="submitBantuan">
            <textarea
              v-model="deskripsi"
              placeholder="Deskripsikan masalah"
              required
              class="border p-2 rounded w-full mb-4 resize-none h-28"
            ></textarea>
            <button
              type="submit"
              class="bg-green-600 hover:bg-green-700 text-white font-semibold rounded px-4 py-2 w-full mb-3"
            >
              Kirim
            </button>
          </form>
          <button @click="showModalBantuan = false" class="text-blue-700 underline">Batal</button>
        </div>
      </div>
    </transition>

    <!-- Modal Grafik -->
    <transition name="fade">
      <div
        v-if="showModalGrafik"
        class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4"
      >
        <div class="bg-white rounded-xl shadow-lg w-full max-w-5xl max-h-[90vh] overflow-auto p-6 relative">
          <button @click="showModalGrafik = false" class="absolute top-2 right-2 text-gray-600 hover:text-black text-xl">&times;</button>
          <h2 class="text-lg font-bold mb-4 text-[#071556] text-center">Grafik Jumlah Terkena dan Tidak Terkena Stunting</h2>
          <div style="height: 500px;">
            <BarChart2 style="width: 100%; height: 100%;" />
          </div>
        </div>
      </div>
    </transition>
  </AppLayout>
  
</template>

<style scoped>
.masked-text {
  font-size: 2rem;
  font-weight: bold;
  color: #071556;
  background-image: url('https://images.unsplash.com/photo-1732535725600-f805d8b33c9c?...');
  background-size: 200%;
  background-position: 0 50%;
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: #071556;
  animation: animate-background 10s infinite alternate linear;
}

@keyframes animate-background {
  0% {
    background-position: 0 50%;
  }
  100% {
    background-position: 100% 50%;
  }
}


</style>
