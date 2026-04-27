<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { type BreadcrumbItem } from '@/types';
import { EyeIcon, FunnelIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { MagnifyingGlassIcon } from '@heroicons/vue/24/solid';
import { Inertia } from '@inertiajs/inertia';

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Beranda', href: '/dashboard' },
  { title: 'Calon Penagantin', href: '/calon-pengantin' },
];

interface Catin {
  id: number;
  nik_catin1: string;
  nama_catin1: string;
  nik_catin2: string;
  nama_catin2: string;
  tanggal_rencana_pernikahan: string;
  tanggal_kunjungan: string;
  indeks_massa_tubuh: string;
  kadar_hemoglobin: string;
  LILA: string;
  menggunakan_alat_kontrasepsi: string;
  catin_wanita_merokok_terpapar: string;
  catin_pria_merokok_terpapar: string;
  sumber_air_minum: string;
  fasilitas_BAB: string;
  mendapatkan_tablet_tambah_darah: string; 
  meminum_tablet_tambah_darah: string;
  niktpk: string;
}

const { props } = usePage<{
  auth: { user: { role: string } };
  catins: Catin[];
}>();

const user = props.auth.user;
const catins = ref<Catin[]>(props.catins);
const search = ref('');
const itemsPerPage = ref(10);
const currentPage = ref(1);
const searchCategory = ref('nama_catin1');
const showAdvancedFilter = ref(false);

// Advanced filter parameters
const filters = ref({
  tanggal_pernikahan_dari: '',
  tanggal_pernikahan_sampai: '',
  indeks_massa_tubuh_min: '',
  indeks_massa_tubuh_max: '',
  kadar_hemoglobin_min: '',
  kadar_hemoglobin_max: '',
  LILA_min: '',
  LILA_max: '',
  menggunakan_alat_kontrasepsi: '',
  catin_wanita_merokok_terpapar: '',
  catin_pria_merokok_terpapar: '',
  sumber_air_minum: '',
  fasilitas_BAB: '',
  mendapatkan_tablet_tambah_darah: '',
  meminum_tablet_tambah_darah: ''
});

const booleanOptions = [
  { value: '', label: 'Semua' },
  { value: 'Ya', label: 'Ya' },
  { value: 'Tidak', label: 'Tidak' }
];

const sumberAirOptions = [
  { value: '', label: 'Semua' },
  { value: 'Air kemasan/Isi ulang', label: 'Air kemasan/Isi ulang' },
  { value: 'Ledeng/PAM', label: 'Ledeng/PAM' },
  { value: 'Sumur bor/Pompa', label: 'Sumur bor/Pompa' },
  { value: 'Sumur terlindungi', label: 'Sumur terlindungi' },
  { value: 'Sumur tak terlindungi', label: 'Sumur tak terlindungi' },
  { value: 'Mata air terlindungi', label: 'Mata air terlindungi' },
  { value: 'Mata air tak terlindungi', label: 'Mata air tak terlindungi' },
  { value: 'Air permukaan (sungai/danau/waduk/kolam/irigasi)', label: 'Air permukaan (sungai/danau/waduk/kolam/irigasi)' },
  { value: 'Air hujan', label: 'Air hujan' },
  { value: 'Lainnya', label: 'Lainnya' }
];

const fasilitasBabOptions = [
  { value: '', label: 'Semua' },
  { value: 'Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL', label: 'Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL' },
  { value: 'Jamban pada MCK komunal dengan leher angsa dan tangki/septik/IPAL', label: 'Jamban pada MCK komunal dengan leher angsa dan tangki/septik/IPAL' },
  { value: 'Lainnya', label: 'Lainnya' },
  { value: 'Tidak ada', label: 'Tidak ada' }
];

// Reset filters function
const resetFilters = () => {
  Object.keys(filters.value).forEach(key => {
    filters.value[key as keyof typeof filters.value] = '';
  });
};

// Watch for filter changes to reset page
watch([filters, search, searchCategory, itemsPerPage], () => {
  currentPage.value = 1;
}, { deep: true });

const filteredCatin = computed(() => {
  const keyword = search.value.toLowerCase();
  const category = searchCategory.value;

  return catins.value.filter((data) => {
    // Basic search
    const basicSearchMatch = String(data[category as keyof Catin]).toLowerCase().includes(keyword);
    if (!basicSearchMatch) return false;
    
    // Advanced filter checks
    if (filters.value.tanggal_pernikahan_dari && data.tanggal_rencana_pernikahan < filters.value.tanggal_pernikahan_dari) return false;
    if (filters.value.tanggal_pernikahan_sampai && data.tanggal_rencana_pernikahan > filters.value.tanggal_pernikahan_sampai) return false;
    
    // Numeric range checks with safe parsing
    const imt = parseFloat(data.indeks_massa_tubuh) || 0;
    const imtMin = filters.value.indeks_massa_tubuh_min !== '' ? parseFloat(filters.value.indeks_massa_tubuh_min) : null;
    const imtMax = filters.value.indeks_massa_tubuh_max !== '' ? parseFloat(filters.value.indeks_massa_tubuh_max) : null;
    if (imtMin !== null && imt < imtMin) return false;
    if (imtMax !== null && imt > imtMax) return false;
    
    const hb = parseFloat(data.kadar_hemoglobin) || 0;
    const hbMin = filters.value.kadar_hemoglobin_min !== '' ? parseFloat(filters.value.kadar_hemoglobin_min) : null;
    const hbMax = filters.value.kadar_hemoglobin_max !== '' ? parseFloat(filters.value.kadar_hemoglobin_max) : null;
    if (hbMin !== null && hb < hbMin) return false;
    if (hbMax !== null && hb > hbMax) return false;
    
    const lila = parseFloat(data.LILA) || 0;
    const lilaMin = filters.value.LILA_min !== '' ? parseFloat(filters.value.LILA_min) : null;
    const lilaMax = filters.value.LILA_max !== '' ? parseFloat(filters.value.LILA_max) : null;
    if (lilaMin !== null && lila < lilaMin) return false;
    if (lilaMax !== null && lila > lilaMax) return false;
    
    // Dropdown filter checks - only filter if a specific value is selected
    if (filters.value.menggunakan_alat_kontrasepsi && data.menggunakan_alat_kontrasepsi !== filters.value.menggunakan_alat_kontrasepsi) return false;
    if (filters.value.catin_wanita_merokok_terpapar && data.catin_wanita_merokok_terpapar !== filters.value.catin_wanita_merokok_terpapar) return false;
    if (filters.value.catin_pria_merokok_terpapar && data.catin_pria_merokok_terpapar !== filters.value.catin_pria_merokok_terpapar) return false;
    if (filters.value.sumber_air_minum && data.sumber_air_minum !== filters.value.sumber_air_minum) return false;
    if (filters.value.fasilitas_BAB && data.fasilitas_BAB !== filters.value.fasilitas_BAB) return false;
    if (filters.value.mendapatkan_tablet_tambah_darah && data.mendapatkan_tablet_tambah_darah !== filters.value.mendapatkan_tablet_tambah_darah) return false;
    if (filters.value.meminum_tablet_tambah_darah && data.meminum_tablet_tambah_darah !== filters.value.meminum_tablet_tambah_darah) return false;
    
    return true;
  });
});

const paginatedCatin = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return filteredCatin.value.slice(start, start + itemsPerPage.value);
});

const totalPages = computed(() => Math.ceil(filteredCatin.value.length / itemsPerPage.value));

const changePage = (page: number) => {
  currentPage.value = page;
};

const viewData = (nik: string) => {
  Inertia.visit(`/catin/${nik}`);
};

const toggleAdvancedFilter = () => {
  showAdvancedFilter.value = !showAdvancedFilter.value;
};


// Modal bantuan
const showModalBantuan = ref(false);
const deskripsi = ref('');

// Cek role untuk tombol bantuan (admin atau TPK)
const isAdminOrTPK = user.role === 'admin' || user.role === 'TPK';

// Fungsi submit permintaan bantuan
function submitBantuan() {
  if (!deskripsi.value.trim()) {
    alert('Deskripsi wajib diisi.');
    return;
  }
  Inertia.post('/bantuan/request', {
    deskripsi: deskripsi.value,
  }, {
    onSuccess: () => {
      alert('Permintaan bantuan berhasil dikirim');
      deskripsi.value = '';
      showModalBantuan.value = false;
    },
    onError: () => alert('Gagal mengirim permintaan bantuan'),
  });
}

</script>

<template>
  <Head title="Data Catin" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6" >
      <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
        <div class="flex items-center gap-2">
          <label for="itemsPerPage" class="text-sm text-gray-600">Tampilkan:</label>
          <select v-model="itemsPerPage" id="itemsPerPage" class="border border-orange-500 rounded-lg px-3 py-1 text-sm text-orange-500">
            
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
            <option :value="1000">1000</option>
          </select>
        </div>

        <div class="flex gap-2 items-center">
          <div class="relative w-full md:w-auto">
            <div class="flex items-center border border-orange-500 rounded-lg px-2 py-1 bg-white">
              <MagnifyingGlassIcon class="w-5 h-5 text-neutral-400" />
              <input
                v-model="search"
                type="text"
                placeholder="Cari..."
                class="w-full border-none outline-none text-sm text-neutral-700 bg-transparent"
              />
            </div>
          </div>
          <button 
            @click="toggleAdvancedFilter" 
            class="flex items-center gap-1 border border-orange-500 rounded-lg px-3 py-1 text-sm"
            :class="showAdvancedFilter ? 'bg-orange-500 text-white' : 'bg-white text-orange-500'"
          >
            <FunnelIcon class="w-4 h-4" /> Filter Lanjutan
          </button>
        </div>
      </div>

      <!-- Tombol Minta Bantuan hanya untuk Admin dan TPK -->
      <button
        v-if="isAdminOrTPK"
        @click="showModalBantuan = true"
        class="fixed bottom-6 right-6 bg-[#071556] hover:bg-purple-700 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg transition-transform duration-300 hover:scale-110"
        title="Minta Bantuan"
        aria-label="Tombol Minta Bantuan"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 3.866-3.582 7-8 7a8.96 8.96 0 01-4.743-1.365L3 19l1.365-5.257A7.974 7.974 0 013 12c0-3.866 3.582-7 8-7s8 3.134 8 7z" />
        </svg>
      </button>

      <!-- Modal Permintaan Bantuan -->
      <transition name="fade">
        <div
          v-if="showModalBantuan"
          class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center z-50"
        >
          <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4 relative text-center">
            <button
              @click="showModalBantuan = false"
              class="absolute top-2 right-2 text-gray-600 hover:text-black text-xl"
            >&times;</button>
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

      <!-- Advanced Filter Panel -->
      <div v-if="showAdvancedFilter" class="bg-orange-50 p-4 mb-4 rounded-lg border border-orange-200 shadow-sm">
        <div class="flex justify-between items-center mb-3">
          <h3 class="font-medium text-orange-700">Filter Pencarian Lanjutan</h3>
          <div class="flex gap-2">
            <button @click="resetFilters" class="px-3 py-1 text-xs bg-gray-500 hover:bg-gray-600 text-white rounded-md">
              Reset
            </button>
            <button @click="toggleAdvancedFilter" class="text-orange-500 hover:text-orange-700">
              <XMarkIcon class="w-5 h-5" />
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <!-- Tanggal Pernikahan Filter -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Tanggal Rencana Pernikahan</label>
            <div class="flex items-center gap-2">
              <div class="flex-1">
                <input 
                  v-model="filters.tanggal_pernikahan_dari" 
                  type="date" 
                  class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
                  placeholder="Dari"
                />
              </div>
              <span class="text-gray-500">-</span>
              <div class="flex-1">
                <input 
                  v-model="filters.tanggal_pernikahan_sampai" 
                  type="date" 
                  class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
                  placeholder="Sampai"
                />
              </div>
            </div>
          </div>

          <!-- Kadar Hemoglobin Filter -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Kadar Hemoglobin</label>
            <div class="flex items-center gap-2">
              <div class="flex-1">
                <input 
                  v-model="filters.kadar_hemoglobin_min" 
                  type="number" 
                  step="0.1"
                  class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
                  placeholder="Min"
                />
              </div>
              <span class="text-gray-500">-</span>
              <div class="flex-1">
                <input 
                  v-model="filters.kadar_hemoglobin_max" 
                  type="number" 
                  step="0.1"
                  class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
                  placeholder="Max"
                />
              </div>
            </div>
          </div>

          <!-- LILA Filter -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">LILA</label>
            <div class="flex items-center gap-2">
              <div class="flex-1">
                <input 
                  v-model="filters.LILA_min" 
                  type="number" 
                  step="0.1"
                  class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
                  placeholder="Min"
                />
              </div>
              <span class="text-gray-500">-</span>
              <div class="flex-1">
                <input 
                  v-model="filters.LILA_max" 
                  type="number" 
                  step="0.1"
                  class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
                  placeholder="Max"
                />
              </div>
            </div>
          </div>

          <!-- Catin Wanita Merokok Filter -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Catin Wanita Merokok/Terpapar</label>
            <select 
              v-model="filters.catin_wanita_merokok_terpapar" 
              class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
            >
              <option v-for="option in booleanOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
          </div>

          <!-- Catin Pria Merokok Filter -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Catin Pria Merokok/Terpapar</label>
            <select 
              v-model="filters.catin_pria_merokok_terpapar" 
              class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
            >
              <option v-for="option in booleanOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
          </div>

          <!-- Sumber Air Minum Filter -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Sumber Air Minum</label>
            <select 
              v-model="filters.sumber_air_minum" 
              class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
            >
              <option v-for="option in sumberAirOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
          </div>

          <!-- Fasilitas BAB Filter -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Fasilitas BAB</label>
            <select 
              v-model="filters.fasilitas_BAB" 
              class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
            >
              <option v-for="option in fasilitasBabOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
          </div>

          <!-- Mendapatkan Tablet Tambah Darah Filter -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Mendapatkan Tablet Tambah Darah</label>
            <select 
              v-model="filters.mendapatkan_tablet_tambah_darah" 
              class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
            >
              <option v-for="option in booleanOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
          </div>

          <!-- Meminum Tablet Tambah Darah Filter -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Meminum Tablet Tambah Darah</label>
            <select 
              v-model="filters.meminum_tablet_tambah_darah" 
              class="w-full border border-orange-300 rounded px-2 py-1 text-sm"
            >
              <option v-for="option in booleanOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
          </div>

        </div>
      </div>

      <div class="overflow-x-auto border border-orange-100 rounded-lg shadow">
        <table class="min-w-full">
          <thead class="bg-orange-500 text-white">
            <tr>
              <th class="px-4 py-2 text-left text-sm">No</th>
              <th class="px-4 py-2 text-left text-sm">NIK Calon Wanita</th>
              <th class="px-4 py-2 text-left text-sm">Nama Calon Wanita</th>
              <th class="px-4 py-2 text-left text-sm">NIK Calon Pria</th>
              <th class="px-4 py-2 text-left text-sm">Nama Calon Pria</th>
              <th class="px-4 py-2 text-left text-sm">Tanggal Rencana Pernikahan</th>
              <th v-if="user.role !== 'TPK'" class="px-4 py-2 text-left text-sm">TPK</th>
              <th class="px-4 py-2 text-left text-sm">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="paginatedCatin.length === 0" class="text-center text-gray-500">
              <td colspan="8" class="px-4 py-4">Tidak ada data catin.</td>
            </tr>
            <tr v-for="(data, index) in paginatedCatin" :key="data.id" class="hover:bg-orange-50 border-t border-orange-200">
              <td class="px-4 py-2 text-sm">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="px-4 py-2 text-sm">{{ data.nik_catin1 }}</td>
              <td class="px-4 py-2 text-sm">{{ data.nama_catin1 }}</td>
              <td class="px-4 py-2 text-sm">{{ data.nik_catin2 }}</td>
              <td class="px-4 py-2 text-sm">{{ data.nama_catin2 }}</td>
              <td class="px-4 py-2 text-sm">{{ data.tanggal_rencana_pernikahan }}</td>
              <td v-if="user.role !== 'TPK'" class="px-4 py-2 text-sm">{{ data.niktpk }}</td>
              <td class="px-4 py-2">
                <button @click="viewData(data.nik_catin1)" class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                  <EyeIcon class="w-5 h-5" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

        <div class="flex justify-end items-center gap-1 p-2">
        <button @click="changePage(currentPage - 1)" :disabled="currentPage === 1" class="px-2 py-1 text-xs bg-gray-800 text-white rounded-md disabled:opacity-50">&laquo;</button>
        <button v-if="currentPage > 1" @click="changePage(currentPage - 1)" class="px-2 py-1 text-xs bg-gray-700 text-white rounded-md">{{ currentPage - 1 }}</button>
        <span class="px-2 py-1 text-xs bg-orange-600 text-white rounded-md font-semibold">{{ currentPage }}</span>
        <button v-if="currentPage < totalPages" @click="changePage(currentPage + 1)" class="px-2 py-1 text-xs bg-gray-700 text-white rounded-md">{{ currentPage + 1 }}</button>
        <button @click="changePage(currentPage + 1)" :disabled="currentPage === totalPages" class="px-2 py-1 text-xs bg-gray-800 text-white rounded-md disabled:opacity-50">&raquo;</button>
      </div>
      </div>
 
  </AppLayout>
</template>

<style scoped>
.hover\:bg-orange-50:hover {
  background-color: #fff7ed; /* Light orange */
}
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
.animate-fade-in {
  animation: fadeIn 1s ease-in;
}
</style>