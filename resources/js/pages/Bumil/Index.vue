<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { type BreadcrumbItem } from '@/types';
import { EyeIcon } from '@heroicons/vue/24/outline';
import { MagnifyingGlassIcon, FunnelIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { Inertia } from '@inertiajs/inertia';

interface Bumil {
  nik: string;
  nama: string;
  kecamatan: string;
  kelurahan: string;
  stunting: string;
  niktpk: string;
  usia_kehamilan?: number;
  tinggi_badan?: number;
  berat_badan_saat_ini?: number;
  indeks_massa_tubuh?: number;
  kadar_hemoglobin?: number;
  LILA?: number;
  riwayat_penyakit?: string;
  mendapatkan_tablet_tambah_darah?: string;
  meminum_table_tambah_darah?: string;
  taksiran_berat_janin?: number;
  meerokok_terpapar?: number;
  menggunakan_alat_kontrasepsi?: number;
}

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Beranda', href: '/dashboard' },
  { title: 'Bumil', href: '/bumil' },
];

const { props } = usePage<{
  auth: { user: { role: string } };
  bumils: Bumil[];
}>();

const user = props.auth.user;
const bumils = ref<Bumil[]>(props.bumils);

const search = ref('');
const itemsPerPage = ref(10);
const currentPage = ref(1);

// Advanced Filter
const showAdvancedFilter = ref(false);
const filters = ref({
  stunting: '',
  kecamatan: '',
  kelurahan: '',
  usia_kehamilan_min: '',
  usia_kehamilan_max: '',
  berat_badan_min: '',
  berat_badan_max: '',
  tinggi_badan_min: '',
  tinggi_badan_max: '',
  kadar_hb_min: '',
  kadar_hb_max: '',
  lila_min: '',
  lila_max: '',
  mendapatkan_tablet_tambah_darah: '',
  meminum_table_tambah_darah: '',
  riwayat_penyakit: '',
  taksiran_berat_janin_min: '',
  taksiran_berat_janin_max: '',
  meerokok_terpapar: '',
  menggunakan_alat_kontrasepsi: ''
});

// Get unique values for dropdown filters
const uniqueKecamatans = computed(() => {
  const unique = [...new Set(bumils.value.map(b => b.kecamatan))];
  return unique.filter(Boolean).sort();
});

const uniqueKelurahans = computed(() => {
  const unique = [...new Set(bumils.value.map(b => b.kelurahan))];
  return unique.filter(Boolean).sort();
});

const filteredBumils = computed(() => {
  const keyword = search.value.toLowerCase();
  
  return bumils.value.filter((bumil) => {
    // Basic search filter
    const matchesSearch = 
      bumil.nama.toLowerCase().includes(keyword) || 
      bumil.nik.toLowerCase().includes(keyword);
    
    if (!matchesSearch) return false;
    
    // Advanced filters
    if (filters.value.stunting && bumil.stunting !== filters.value.stunting) {
      return false;
    }
    
    if (filters.value.kecamatan && bumil.kecamatan !== filters.value.kecamatan) {
      return false;
    }
    
    if (filters.value.kelurahan && bumil.kelurahan !== filters.value.kelurahan) {
      return false;
    }
    
    // Numeric range filters
    if (filters.value.usia_kehamilan_min && 
        (bumil.usia_kehamilan === undefined || bumil.usia_kehamilan < parseFloat(filters.value.usia_kehamilan_min))) {
      return false;
    }
    
    if (filters.value.usia_kehamilan_max && 
        (bumil.usia_kehamilan === undefined || bumil.usia_kehamilan > parseFloat(filters.value.usia_kehamilan_max))) {
      return false;
    }
    
    if (filters.value.berat_badan_min && 
        (bumil.berat_badan_saat_ini === undefined || bumil.berat_badan_saat_ini < parseFloat(filters.value.berat_badan_min))) {
      return false;
    }
    
    if (filters.value.berat_badan_max && 
        (bumil.berat_badan_saat_ini === undefined || bumil.berat_badan_saat_ini > parseFloat(filters.value.berat_badan_max))) {
      return false;
    }
    
    if (filters.value.tinggi_badan_min && 
        (bumil.tinggi_badan === undefined || bumil.tinggi_badan < parseFloat(filters.value.tinggi_badan_min))) {
      return false;
    }
    
    if (filters.value.tinggi_badan_max && 
        (bumil.tinggi_badan === undefined || bumil.tinggi_badan > parseFloat(filters.value.tinggi_badan_max))) {
      return false;
    }
    
    if (filters.value.kadar_hb_min && 
        (bumil.kadar_hemoglobin === undefined || bumil.kadar_hemoglobin < parseFloat(filters.value.kadar_hb_min))) {
      return false;
    }
    
    if (filters.value.kadar_hb_max && 
        (bumil.kadar_hemoglobin === undefined || bumil.kadar_hemoglobin > parseFloat(filters.value.kadar_hb_max))) {
      return false;
    }
    
    if (filters.value.lila_min && 
        (bumil.LILA === undefined || bumil.LILA < parseFloat(filters.value.lila_min))) {
      return false;
    }
    
    if (filters.value.lila_max && 
        (bumil.LILA === undefined || bumil.LILA > parseFloat(filters.value.lila_max))) {
      return false;
    }

    if (filters.value.taksiran_berat_janin_min && 
        (bumil.taksiran_berat_janin === undefined || bumil.taksiran_berat_janin < parseFloat(filters.value.taksiran_berat_janin_min))) {
      return false;
    }
    
    if (filters.value.taksiran_berat_janin_max && 
        (bumil.taksiran_berat_janin === undefined || bumil.taksiran_berat_janin > parseFloat(filters.value.taksiran_berat_janin_max))) {
      return false;
    }
    
    if (filters.value.mendapatkan_tablet_tambah_darah && 
        bumil.mendapatkan_tablet_tambah_darah !== (filters.value.mendapatkan_tablet_tambah_darah)) {
      return false;
    }
    
    if (filters.value.meminum_table_tambah_darah && 
        bumil.meminum_table_tambah_darah !== (filters.value.meminum_table_tambah_darah)) {
      return false;
    }

    if (filters.value.meerokok_terpapar && 
        bumil.meerokok_terpapar !== (filters.value.meerokok_terpapar)) {
      return false;
    }

    if (filters.value.menggunakan_alat_kontrasepsi && 
        bumil.menggunakan_alat_kontrasepsi !== (filters.value.menggunakan_alat_kontrasepsi)) {
      return false;
    }
    
    if (filters.value.riwayat_penyakit && 
        (!bumil.riwayat_penyakit || !bumil.riwayat_penyakit.toLowerCase().includes(filters.value.riwayat_penyakit.toLowerCase()))) {
      return false;
    }
    
    return true;
  });
});

const paginatedBumils = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return filteredBumils.value.slice(start, start + itemsPerPage.value);
});

const totalPages = computed(() => Math.ceil(filteredBumils.value.length / itemsPerPage.value));

const changePage = (page: number) => {
  currentPage.value = page;
};

const viewData = (nik: string) => {
  Inertia.visit(`/bumil/${nik}`);
};

const toggleAdvancedFilter = () => {
  showAdvancedFilter.value = !showAdvancedFilter.value;
};

const resetFilters = () => {
  Object.keys(filters.value).forEach(key => {
    filters.value[key] = '';
  });
};

// Reset to page 1 when filters or search changes
watch([search, filters], () => {
  currentPage.value = 1;
}, { deep: true });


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
  <Head title="Data Bumil" />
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
      <div v-if="showAdvancedFilter" class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-4">
        <div class="flex justify-between items-center mb-3">
          <h3 class="font-medium text-orange-800">Filter Pencarian Lanjutan</h3>
          <div class="flex gap-2">
            <button @click="resetFilters" class="text-sm text-gray-600 hover:text-gray-800">Reset Filter</button>
            <button @click="toggleAdvancedFilter" class="text-orange-600 hover:text-orange-800">
              <XMarkIcon class="w-5 h-5" />
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <!-- Dropdown filters -->
          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Status Stunting</label>
            <select v-model="filters.stunting" class="border border-orange-300 rounded px-2 py-1 text-sm">
              <option value="">Semua</option>
              <option value="Beresiko">Beresiko</option>
              <option value="Tidak Beresiko">Tidak Beresiko</option>
            </select>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Kecamatan</label>
            <select v-model="filters.kecamatan" class="border border-orange-300 rounded px-2 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="kecamatan in uniqueKecamatans" :key="kecamatan" :value="kecamatan">
                {{ kecamatan }}
              </option>
            </select>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Kelurahan</label>
            <select v-model="filters.kelurahan" class="border border-orange-300 rounded px-2 py-1 text-sm">
              <option value="">Semua</option>
              <option v-for="kelurahan in uniqueKelurahans" :key="kelurahan" :value="kelurahan">
                {{ kelurahan }}
              </option>
            </select>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Mendapatkan Tablet Tambah Darah</label>
            <select v-model="filters.mendapatkan_tablet_tambah_darah" class="border border-orange-300 rounded px-2 py-1 text-sm">
              <option value="">Semua</option>
              <option value="Ya">Ya</option>
              <option value="Tidak">Tidak</option>
            </select>
          </div>
          
          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Meminum Tablet Tambah Darah</label>
            <select v-model="filters.meminum_table_tambah_darah" class="border border-orange-300 rounded px-2 py-1 text-sm">
              <option value="">Semua</option>
              <option value="Ya">Ya</option>
              <option value="Tidak">Tidak</option>
            </select>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Merokok atau Terpapar</label>
            <select v-model="filters.meerokok_terpapar" class="border border-orange-300 rounded px-2 py-1 text-sm">
              <option value="">Semua</option>
              <option value="Ya">Ya</option>
              <option value="Tidak">Tidak</option>
            </select>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Penggunaan kontrasepsi</label>
            <select v-model="filters.menggunakan_alat_kontrasepsi" class="border border-orange-300 rounded px-2 py-1 text-sm">
              <option value="">Semua</option>
              <option value="Ya">Ya</option>
              <option value="Tidak">Tidak</option>
            </select>
          </div>

          <!-- Range filters -->
          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Usia Kehamilan (minggu)</label>
            <div class="flex gap-2 items-center">
              <input 
                v-model="filters.usia_kehamilan_min" 
                type="number" 
                placeholder="Min" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
              <span class="text-gray-500">-</span>
              <input 
                v-model="filters.usia_kehamilan_max" 
                type="number" 
                placeholder="Max" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
            </div>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Tinggi Badan (cm)</label>
            <div class="flex gap-2 items-center">
              <input 
                v-model="filters.tinggi_badan_min" 
                type="number" 
                placeholder="Min" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
              <span class="text-gray-500">-</span>
              <input 
                v-model="filters.tinggi_badan_max" 
                type="number" 
                placeholder="Max" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
            </div>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Berat Badan (kg)</label>
            <div class="flex gap-2 items-center">
              <input 
                v-model="filters.berat_badan_min" 
                type="number" 
                placeholder="Min" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
              <span class="text-gray-500">-</span>
              <input 
                v-model="filters.berat_badan_max" 
                type="number" 
                placeholder="Max" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
            </div>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Kadar Hemoglobin (g/dL)</label>
            <div class="flex gap-2 items-center">
              <input 
                v-model="filters.kadar_hb_min" 
                type="number" 
                placeholder="Min" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
              <span class="text-gray-500">-</span>
              <input 
                v-model="filters.kadar_hb_max" 
                type="number" 
                placeholder="Max" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
            </div>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">LILA (cm)</label>
            <div class="flex gap-2 items-center">
              <input 
                v-model="filters.lila_min" 
                type="number" 
                placeholder="Min" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
              <span class="text-gray-500">-</span>
              <input 
                v-model="filters.lila_max" 
                type="number" 
                placeholder="Max" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
            </div>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Taksiran berat janin (cm)</label>
            <div class="flex gap-2 items-center">
              <input 
                v-model="filters.taksiran_berat_janin_min" 
                type="number" 
                placeholder="Min" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
              <span class="text-gray-500">-</span>
              <input 
                v-model="filters.taksiran_berat_janin_max" 
                type="number" 
                placeholder="Max" 
                class="border border-orange-300 rounded px-2 py-1 text-sm w-full"
              />
            </div>
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-600">Riwayat Penyakit</label>
            <input 
              v-model="filters.riwayat_penyakit" 
              type="text" 
              placeholder="Masukkan riwayat penyakit" 
              class="border border-orange-300 rounded px-2 py-1 text-sm"
            />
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
              <th class="px-4 py-2 text-left text-sm">Stunting</th>
              <th v-if="user.role !== 'TPK'" class="px-4 py-2 text-left text-sm">TPK</th>
              <th class="px-4 py-2 text-left text-sm">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="paginatedBumils.length === 0">
              <td colspan="8" class="text-center py-4 text-gray-500 text-sm">Tidak ada data bumil.</td>
            </tr>
            <tr
              v-for="(bumil, index) in paginatedBumils"
              :key="bumil.nik"
              class="hover:bg-orange-100  border-t border-orange-100"
            >
              <td class="px-4 py-2 text-sm">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="px-4 py-2 text-sm">{{ bumil.nik }}</td>
              <td class="px-4 py-2 text-sm">{{ bumil.nama }}</td>
              <td class="px-4 py-2 text-sm">{{ bumil.kecamatan }}</td>
              <td class="px-4 py-2 text-sm">{{ bumil.kelurahan }}</td>
              <td class="px-4 py-2 text-sm">{{ bumil.stunting }}</td>
              <td v-if="user.role !== 'TPK'" class="px-4 py-2 text-sm">{{ bumil.niktpk }}</td>
              <td class="px-4 py-2 text-sm flex items-center">
                <button @click="viewData(bumil.nik)" class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                  <EyeIcon class="w-5 h-5" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Filter info banner -->
      <div v-if="hasActiveFilters" class="my-2 p-2 bg-orange-50 border border-orange-200 rounded text-sm text-orange-700">
        {{ filteredBumils.length }} dari {{ bumils.length }} data ditampilkan sesuai filter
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