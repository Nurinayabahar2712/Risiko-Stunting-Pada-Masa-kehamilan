<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import type { BreadcrumbItem } from '@/types';
import { EyeIcon, FunnelIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline';
import { Inertia } from '@inertiajs/inertia';

interface Baduta {
  id: number;
  nik: string;
  nama: string;
  kecamatan: string;
  kelurahan: string;
  nama_ibu: string;
  stunting: string;
  niktpk: string;
  jumlah_anak_kandung?: number;
  urutan_anak?: number;
  asi_eksklusif?: string;
  sumber_air_minum?: string;
  fasilitas_BAB?: string;
  menggunakan_alat_kontrasepsi?: string;
  meerokok_terpapar?: string;
  mengisi_KKA_status?: string;
  status_stunting?: string;
}

interface FilterOptions {
  stunting: string[];
  kecamatan: string[];
  kelurahan: string[];
  asi_eksklusif: string[];
  sumber_air_minum: string[];
  fasilitas_BAB: string[];
  kontrasepsi: string[];
  merokok: string[];
  mengisi_KKA_status: string[];
  status_stunting: string[];
}

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Beranda', href: '/dashboard' },
  { title: 'Baduta', href: '/baduta' },
];

const { props } = usePage<{
  auth: { user: { role: string } };
  badutas: Baduta[];
}>();

const user = props.auth.user;
const badutas = ref<Baduta[]>(props.badutas);

// Basic search
const search = ref('');

// Advanced filtering
const showAdvancedFilter = ref(false);
const filterParams = ref({
  kecamatan: '',
  kelurahan: '',
  stunting: '',
  asi_eksklusif: '',
  sumber_air_minum: '',
  fasilitas_BAB: '',
  menggunakan_alat_kontrasepsi: '',
  meerokok_terpapar: '',
  mengisi_KKA_status: '',
  status_stunting: '',
  jumlah_anak_min: '',
  jumlah_anak_max: '',
  urutan_anak: '',
});

// Options for dropdowns
const filterOptions = ref<FilterOptions>({
  stunting: ['Ya', 'Tidak'],
  kecamatan: [],
  kelurahan: [],
  asi_eksklusif: ['Ya', 'Tidak'],
  sumber_air_minum: ['Air kemasan/Isi ulang', 'Ledeng/PAM', 'Sumur bor/Pompa', 'Sumur terlindungi', 'Sumur tak terlindungi', 'Mata air terlindungi', 'Mata air tak terlindungi','Air permukaan (sungai/danau/waduk/kolam/irigasi)', 'Air hujan', 'Lainnya'],
  fasilitas_BAB: ['Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL', 'Jamban pada MCK komunal dengan leher angsa dan tangki/septik/IPAL', 'Lainnya', 'Tidak ada'],
  kontrasepsi: ['Ya', 'Tidak'],
  merokok: ['Ya', 'Tidak'],
  mengisi_KKA_status: ['Ya', 'Tidak'],
  status_stunting: []
});

// Pagination
const itemsPerPage = ref(10);
const currentPage = ref(1);

// Modal bantuan
const showModalBantuan = ref(false);
const deskripsi = ref('');

// Cek role untuk tombol bantuan (admin atau TPK)
const isAdminOrTPK = user.role === 'admin' || user.role === 'TPK';

// Generate unique values for dropdowns
onMounted(() => {
  filterOptions.value.kecamatan = [...new Set(badutas.value.map(b => b.kecamatan))];
  filterOptions.value.kelurahan = [...new Set(badutas.value.map(b => b.kelurahan))];
});

const resetFilters = () => {
  Object.keys(filterParams.value).forEach(key => {
    filterParams.value[key as keyof typeof filterParams.value] = '';
  });
};

const filteredBaduta = computed(() => {
  const keyword = search.value.toLowerCase();
  
  return badutas.value.filter((baduta) => {
    const matchesSearch = 
      baduta.nama.toLowerCase().includes(keyword) || 
      baduta.nik.toLowerCase().includes(keyword);
    
    if (!matchesSearch) return false;
    
    if (showAdvancedFilter.value) {
      if (filterParams.value.stunting && baduta.stunting !== filterParams.value.stunting) return false;
      if (filterParams.value.kecamatan && baduta.kecamatan !== filterParams.value.kecamatan) return false;
      if (filterParams.value.kelurahan && baduta.kelurahan !== filterParams.value.kelurahan) return false;
      if (filterParams.value.asi_eksklusif && baduta.asi_eksklusif !== filterParams.value.asi_eksklusif) return false;
      if (filterParams.value.sumber_air_minum && baduta.sumber_air_minum !== filterParams.value.sumber_air_minum) return false;
      if (filterParams.value.fasilitas_BAB && baduta.fasilitas_BAB !== filterParams.value.fasilitas_BAB) return false;
      if (filterParams.value.menggunakan_alat_kontrasepsi && baduta.menggunakan_alat_kontrasepsi !== filterParams.value.menggunakan_alat_kontrasepsi) return false;
      if (filterParams.value.meerokok_terpapar && baduta.meerokok_terpapar !== filterParams.value.meerokok_terpapar) return false;
      if (filterParams.value.mengisi_KKA_status && baduta.mengisi_KKA_status !== filterParams.value.mengisi_KKA_status) return false;
      if (filterParams.value.jumlah_anak_min && (baduta.jumlah_anak_kandung === undefined || baduta.jumlah_anak_kandung < parseInt(filterParams.value.jumlah_anak_min))) return false;
      if (filterParams.value.jumlah_anak_max && (baduta.jumlah_anak_kandung === undefined || baduta.jumlah_anak_kandung > parseInt(filterParams.value.jumlah_anak_max))) return false;
      if (filterParams.value.urutan_anak && (baduta.urutan_anak === undefined || baduta.urutan_anak !== parseInt(filterParams.value.urutan_anak))) return false;
    }
    
    return true;
  });
});

const toggleAdvancedFilter = () => {
  showAdvancedFilter.value = !showAdvancedFilter.value;
};

const paginatedBaduta = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return filteredBaduta.value.slice(start, start + itemsPerPage.value);
});

const totalPages = computed(() => Math.ceil(filteredBaduta.value.length / itemsPerPage.value));

const changePage = (page: number) => {
  currentPage.value = page;
};

const viewData = (nik: string) => {
  Inertia.visit(`/baduta/${nik}`);
};

const hasActiveFilters = computed(() => {
  return Object.values(filterParams.value).some(value => value !== '');
});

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
  <Head title="Data Baduta" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-5" >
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
            <MagnifyingGlassIcon class="w-5 h-5 text-neutral-400" />
            <input 
              v-model="search" 
              type="text" 
              placeholder="Cari nama atau NIK..."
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
          <!-- Semua dropdown filter yang sudah ada -->
          <!-- Stunting Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Status Stunting</label>
            <select v-model="filterParams.stunting" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="kec in filterOptions.stunting" :key="kec" :value="kec">{{ kec }}</option>
            </select>
          </div>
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
          <!-- Asi Eksklusif Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">ASI Eksklusif</label>
            <select v-model="filterParams.asi_eksklusif" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.asi_eksklusif" :key="opt" :value="opt">{{ opt }}</option>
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
              <option v-for="opt in filterOptions.kontrasepsi" :key="opt" :value="opt">{{ opt }}</option>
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
          <!-- Mengisi KKA Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Mengisi KKA</label>
            <select v-model="filterParams.mengisi_KKA_status" class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="opt in filterOptions.mengisi_KKA_status" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          <!-- Jumlah Anak Range Filter -->
          <div class="flex gap-2">
            <div class="w-1/2">
              <label class="block text-sm text-gray-600 mb-1">Jumlah Anak Min</label>
              <input 
                v-model="filterParams.jumlah_anak_min" 
                type="number" 
                min="1"
                class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm" 
              />
            </div>
            <div class="w-1/2">
              <label class="block text-sm text-gray-600 mb-1">Jumlah Anak Max</label>
              <input 
                v-model="filterParams.jumlah_anak_max" 
                type="number" 
                min="1"
                class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm" 
              />
            </div>
          </div>
          <!-- Urutan Anak Filter -->
          <div>
            <label class="block text-sm text-gray-600 mb-1">Urutan Anak</label>
            <input 
              v-model="filterParams.urutan_anak" 
              type="number" 
              min="1"
              class="w-full border border-gray-300 rounded-md px-3 py-1 text-sm" 
            />
          </div>
        </div>
      </div>

      <div class="overflow-x-auto border border-orange-100 rounded-lg shadow" >
        <table class="min-w-full" >
          <thead class="bg-orange-500 text-white">
            <tr>
              <th class="px-4 py-2 text-left text-sm">No</th>
              <th class="px-4 py-2 text-left text-sm">NIK</th>
              <th class="px-4 py-2 text-left text-sm">Nama</th>
              <th class="px-4 py-2 text-left text-sm">Nama Ibu</th>
              <th class="px-4 py-2 text-left text-sm">Kecamatan</th>
              <th class="px-4 py-2 text-left text-sm">Kelurahan</th>
              <th class="px-4 py-2 text-left text-sm">Stunting</th>
              <th v-if="user.role !== 'TPK'" class="px-4 py-2 text-left text-sm">TPK</th>
              <th class="px-4 py-2 text-left text-sm">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="paginatedBaduta.length === 0">
              <td :colspan="user.role !== 'TPK' ? 9 : 8" class="text-center py-4 text-gray-500 text-sm">Tidak ada data baduta.</td>
            </tr>
            <tr v-for="(baduta, index) in paginatedBaduta" :key="baduta.nik" class="hover:bg-orange-100  border-t border-orange-100">
              <td class="px-4 py-2 text-sm">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="px-4 py-2 text-sm">{{ baduta.nik }}</td>
              <td class="px-4 py-2 text-sm">{{ baduta.nama }}</td>
              <td class="px-4 py-2 text-sm">{{ baduta.nama_ibu }}</td>
              <td class="px-4 py-2 text-sm">{{ baduta.kecamatan }}</td>
              <td class="px-4 py-2 text-sm">{{ baduta.kelurahan }}</td>
              <td class="px-4 py-2 text-sm">{{ baduta.stunting }}</td>
              <td v-if="user.role !== 'TPK'" class="px-4 py-2 text-sm">{{ baduta.niktpk }}</td>
              <td class="px-4 py-2 text-sm flex items-center">
                <button @click="viewData(baduta.nik)" class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                  <EyeIcon class="w-5 h-5" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Filter info banner -->
      <div v-if="hasActiveFilters" class="my-2 p-2 bg-orange-50 border border-orange-200 rounded text-sm text-orange-700">
        {{ filteredBaduta.length }} dari {{ badutas.length }} data ditampilkan sesuai filter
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
