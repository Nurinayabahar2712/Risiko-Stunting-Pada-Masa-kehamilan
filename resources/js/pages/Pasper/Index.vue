<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import type { BreadcrumbItem } from '@/types';
import { EyeIcon, FunnelIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline';
import { Inertia } from '@inertiajs/inertia';

interface Pasper {
  tanggal_persalinan: string;
  nik: string;
  kecamatan: string;
  kelurahan: string;
  nama: string;
  niktpk?: string; // Optional field
  sumber_air_minum?: string;
  fasilitas_BAB?: string;
  menggunakan_alat_kontrasepsi?: string;
  meerokok_terpapar?: string;
  tempat_persalinan?: string;
  penolong_persalinan?: string;
  cara_persalinan?: string;
  keadaan_bayi?: string;
  meminum_table_tambah_darah?: string;
  komplikasi_nifas?: string;
}

interface FilterOptions {
  kecamatan: string[];
  kelurahan: string[];
  sumber_air_minum: string[];
  fasilitas_BAB: string[];
  menggunakan_alat_kontrasepsi: string[];
  merokok: string[];
  tempat_persalinan: string[];
  penolong_persalinan: string[];
  cara_persalinan: string[];
  keadaan_bayi: string[];
  meminum_table_tambah_darah: string[];
  komplikasi_nifas: string[];
}


const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Beranda', href: '/dashboard' },
  { title: 'Pasca Persalinan', href: '/pasca-persalinan' },
];

const { props } = usePage<{
  pasper: Pasper[];
  auth: { user: { role: string } };
}>();

const user= props.auth.user;
const paspers = ref<Pasper[]>(props.paspers as Pasper[]);


const search = ref('');
const itemsPerPage = ref(10);
const currentPage = ref(1);

// Advanced filtering
const showAdvancedFilter = ref(false);
const filterParams = ref({
  kecamatan: '',
  kelurahan: '',
  sumber_air_minum: '',
  fasilitas_BAB: '',
  kontrasepsi: '',
  meerokok_terpapar: '',
  tempat_persalinan: '',
  penolong_persalinan: '',
  cara_persalinan: '',
  keadaan_bayi: '',
  meminum_table_tambah_darah: '',
  menggunakan_alat_kontrasepsi: '',
  komplikasi_nifas: '',
});

// Options for dropdowns
const filterOptions = ref<FilterOptions>({
  kecamatan: [],
  kelurahan: [],
  sumber_air_minum: ['Air kemasan/Isi ulang', 'Ledeng/PAM', 'Sumur bor/Pompa', 'Sumur terlindungi',
  'Sumur tak terlindungi', 'Mata air terlindungi', 'Mata air tak terlindungi',
  'Air permukaan (sungai/danau/waduk/kolam/irigasi)', 'Air hujan', 'Lainnya'],
  fasilitas_BAB: ['Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL',
  'Jamban pada MCK komunal dengan leher angsa dan tangki/septik/IPAL', 'Lainnya', 'Tidak ada'],
  menggunakan_alat_kontrasepsi: ['Ya', 'Tidak'],
  merokok: ['Ya', 'Tidak'],
  tempat_persalinan: ['Puskesmas', 'Rumah Sakit', 'Bidan', 'Lainnya'],
  penolong_persalinan: ['Dokter Spesialis Kandungan', 'Dokter Umum', 'Bidan', 'Lainnya'],
  cara_persalinan: ['Normal', 'Tindakan/Caesar'],
  keadaan_bayi: ['Sehat','Meninggal'],
  meminum_table_tambah_darah: ['Ya', 'Tidak'],
  komplikasi_nifas: ['Ya', 'Tidak'],
});

// Generate unique values for dropdowns
onMounted(() => {
  filterOptions.value.kecamatan = [...new Set(paspers.value.map(b => b.kecamatan))];
  filterOptions.value.kelurahan = [...new Set(paspers.value.map(b => b.kelurahan))];
});

const resetFilters = () => {
  Object.keys(filterParams.value).forEach(key => {
    filterParams.value[key as keyof typeof filterParams.value] = '';
  });
};

const filteredpaspers = computed(() => {
  const keyword = search.value.toLowerCase();
  
  return paspers.value.filter((pasper) => {
    // Basic search by name or NIK
    const matchesSearch = 
      pasper.nama.toLowerCase().includes(keyword) || 
      pasper.nik.toLowerCase().includes(keyword);
    
    if (!matchesSearch) return false;
    
    // Advanced filters
    if (showAdvancedFilter.value) {
      // Kecamatan filter
      if (filterParams.value.kecamatan && 
          pasper.kecamatan !== filterParams.value.kecamatan) {
        return false;
      }
      
      // Kelurahan filter
      if (filterParams.value.kelurahan && 
          pasper.kelurahan !== filterParams.value.kelurahan) {
        return false;
      }
      
      // Sumber Air Minum filter
      if (filterParams.value.sumber_air_minum && 
          pasper.sumber_air_minum !== filterParams.value.sumber_air_minum) {
        return false;
      }
      
      // Fasilitas BAB filter
      if (filterParams.value.fasilitas_BAB && 
          pasper.fasilitas_BAB !== filterParams.value.fasilitas_BAB) {
        return false;
      }
      
      // Kontrasepsi filter
      if (filterParams.value.menggunakan_alat_kontrasepsi && 
          pasper.menggunakan_alat_kontrasepsi !== filterParams.value.menggunakan_alat_kontrasepsi) {
        return false;
      }
      
      // Merokok filter
      if (filterParams.value.meerokok_terpapar && 
          pasper.meerokok_terpapar !== filterParams.value.meerokok_terpapar) {
        return false;
      }
      
      // KKA filter
      if (filterParams.value.tempat_persalinan && 
          pasper.tempat_persalinan !== filterParams.value.tempat_persalinan) {
        return false;
      }
      
      // Kehadiran Posyandu filter
      if (filterParams.value.penolong_persalinan && 
          pasper.penolong_persalinan !== filterParams.value.penolong_persalinan) {
        return false;
      }

      // Kehadiran Posyandu filter
      if (filterParams.value.cara_persalinan && 
          pasper.cara_persalinan !== filterParams.value.cara_persalinan) {
        return false;
      }

      // Kehadiran Posyandu filter
      if (filterParams.value.keadaan_bayi && 
          pasper.keadaan_bayi !== filterParams.value.keadaan_bayi) {
        return false;
      }

      // Kehadiran Posyandu filter
      if (filterParams.value.meminum_table_tambah_darah && 
          pasper.meminum_table_tambah_darah !== filterParams.value.meminum_table_tambah_darah) {
        return false;
      }
      
      // Komplikasi masa nifas
      if (filterParams.value.komplikasi_nifas && 
          pasper.komplikasi_nifas !== filterParams.value.komplikasi_nifas) {
        return false;
      }
    }
    
    return true;
  });
});

const toggleAdvancedFilter = () => {
  showAdvancedFilter.value = !showAdvancedFilter.value;
};

// Paginate filtered data
const paginatedPaspers = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return filteredpaspers.value.slice(start, start + itemsPerPage.value);
});

// Total pages calculation
const totalPages = computed(() => Math.ceil(filteredpaspers.value.length / itemsPerPage.value));

const changePage = (page: number) => {
  currentPage.value = page;
};

const viewData = (nik: string) => {
  Inertia.visit(`/pasper/${nik}`);
};

// Check if any filters are active
const hasActiveFilters = computed(() => {
  return Object.values(filterParams.value).some(value => value !== '');
});


// / Modal bantuan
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
  <Head title="Pasca Persalinan" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6">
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

        <div class="flex items-center gap-2">
          <div class="flex items-center border border-orange-500 rounded-lg px-2 py-1 bg-white">
            <svg class="w-5 h-5 text-neutral-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input 
              v-model="search" 
              type="text" 
              placeholder="Cari..."
              class="w-full border-none outline-none text-sm text-neutral-700 bg-transparent" 
            />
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
      <div v-if="showAdvancedFilter" class="bg-orange-50 border border-orange-500 rounded-lg p-4 mb-4">
        <div class="flex justify-between items-center mb-3">
          <h3 class="text-lg font-medium text-orange-800">Filter Lanjutan</h3>
          <div class="flex gap-2">
            <button 
              @click="resetFilters" 
              class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 flex items-center gap-1"
              :class="{ 'opacity-50 cursor-not-allowed': !hasActiveFilters }"
              :disabled="!hasActiveFilters"
            >
              <XMarkIcon class="w-4 h-4" /> Reset
            </button>
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <!-- Kecamatan Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Kecamatan</label>
            <select v-model="filterParams.kecamatan" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="kec in filterOptions.kecamatan" :key="kec" :value="kec">{{ kec }}</option>
            </select>
          </div>
          
          <!-- Kelurahan Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Kelurahan</label>
            <select v-model="filterParams.kelurahan" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="kel in filterOptions.kelurahan" :key="kel" :value="kel">{{ kel }}</option>
            </select>
          </div>
          
          <!-- Sumber Air Minum Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Sumber Air Minum</label>
            <select v-model="filterParams.sumber_air_minum" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.sumber_air_minum" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          
          <!-- Fasilitas BAB Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Fasilitas BAB</label>
            <select v-model="filterParams.fasilitas_BAB" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.fasilitas_BAB" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          
          <!-- Kontrasepsi Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Menggunakan Alat Kontrasepsi</label>
            <select v-model="filterParams.menggunakan_alat_kontrasepsi" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.menggunakan_alat_kontrasepsi" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          
          <!-- Merokok Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Terpapar Rokok</label>
            <select v-model="filterParams.meerokok_terpapar" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.merokok" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          <!-- Merokok Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Tempat Persalinan</label>
            <select v-model="filterParams.tempat_persalinan" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.tempat_persalinan" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          <!-- Merokok Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Penolong Persalinan</label>
            <select v-model="filterParams.penolong_persalinan" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.penolong_persalinan" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          <!-- Merokok Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Cara Persalinan</label>
            <select v-model="filterParams.cara_persalinan" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.cara_persalinan" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          <!-- Merokok Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Keadaan Bayi</label>
            <select v-model="filterParams.keadaan_bayi" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.keadaan_bayi" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          <!-- Merokok Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Komplikasi pada masa NIFAS</label>
            <select v-model="filterParams.komplikasi_nifas" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.komplikasi_nifas" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          <!-- Merokok Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Konsumsi tablet tambah darah</label>
            <select v-model="filterParams.meminum_table_tambah_darah" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.meminum_table_tambah_darah" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          
          
        </div>
      </div>

      <div class="overflow-x-auto border border-orange-100 rounded-lg shadow">
        <table class="min-w-full">
          <thead class="bg-orange-500 text-white">
            <tr>
              <th class="px-4 py-2 text-left text-sm">No</th>
              <th class="px-4 py-2 text-left text-sm">NIK</th>
              <th class="px-4 py-2 text-left text-sm">Nama</th>
              <th class="px-4 py-2 text-left text-sm">Kecamatan</th>
              <th class="px-4 py-2 text-left text-sm">Kelurahan</th>
              <th class="px-4 py-2 text-left text-sm">Tanggal Persalinan</th>
              <th v-if="user.role !== 'TPK'" class="px-4 py-2 text-left text-sm">TPK</th>
              <th class="px-4 py-2 text-left text-sm">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="paginatedPaspers.length === 0">
              <td :colspan="user.role !== 'TPK' ? 9 : 8" class="text-center py-4 text-gray-500 text-sm">Tidak ada data pasca persalinan.</td>            </tr>
            <tr
              v-for="(pasper, index) in paginatedPaspers"
              :key="pasper.nik"
              class="hover:bg-orange-100  border-t border-orange-100"
            >
              <td class="px-4 py-2 text-sm">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="px-4 py-2 text-sm">{{ pasper.nik }}</td>
              <td class="px-4 py-2 text-sm">{{ pasper.nama }}</td>
              <td class="px-4 py-2 text-sm">{{ pasper.kecamatan }}</td>
              <td class="px-4 py-2 text-sm">{{ pasper.kelurahan }}</td>
              <td class="px-4 py-2 text-sm">{{ pasper.tanggal_persalinan }}</td>
              <td v-if="user.role !== 'TPK'" class="px-4 py-2 text-sm">{{ pasper.niktpk }}</td>
              <td class="px-4 py-2 text-sm flex items-center">
                <button @click="viewData(pasper.nik)" class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                  <EyeIcon class="w-5 h-5" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Filter info banner -->
      <div v-if="hasActiveFilters" class="my-2 p-2 bg-orange-50 border border-orange-200 rounded text-sm text-orange-700">
        {{ filteredpaspers.length }} dari {{ paspers.length }} data ditampilkan sesuai filter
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
  background-color: #fef2f2; /* Light orange */
}
</style>