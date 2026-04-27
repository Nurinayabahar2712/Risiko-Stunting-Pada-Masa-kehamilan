<script setup lang="ts">
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { EyeIcon, MagnifyingGlassIcon } from '@heroicons/vue/24/outline';
import { Inertia } from '@inertiajs/inertia';
import { type BreadcrumbItem } from '@/types';
import BadutaMap from '@/components/BadutaMap.vue';

// Props dari server (Laravel Controller)
const props = defineProps<{ stuntingData: any[], auth: { user: { role: string } } }>();

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Beranda', href: '/dashboard' },
  { title: 'Data Stunting', href: '/stunting' },
];

const stuntingData = ref([...props.stuntingData]);

const search = ref('');
const itemsPerPage = ref(10);
const currentPage = ref(1);

const showModalBantuan = ref(false);
const deskripsi = ref('');

const userRole = props.auth.user.role;
const isAdminOrTPK = userRole === 'admin' || userRole === 'TPK';

// Filter data berdasarkan search
const filteredStunting = computed(() => {
  const keyword = search.value.toLowerCase();
  return stuntingData.value.filter((data) => {
    return (
      String(data.nik).toLowerCase().includes(keyword) ||
      data.nama.toLowerCase().includes(keyword) ||
      data.kecamatan?.toLowerCase().includes(keyword) ||
      data.kelurahan?.toLowerCase().includes(keyword)
    );
  });
});

// Pagination hasil filter
const paginatedStunting = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return filteredStunting.value.slice(start, start + itemsPerPage.value);
});

const totalPages = computed(() => Math.ceil(filteredStunting.value.length / itemsPerPage.value));

const changePage = (page: number) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
  }
};

const viewData = (data: any) => {
  const kategori = data.statusStunting?.toLowerCase().trim();
  if (kategori === 'baduta') {
    Inertia.visit(`/baduta/${data.nik}`);
  } else if (kategori === 'bumil') {
    Inertia.visit(`/bumil/${data.nik}`);
  } else {
    alert('Kategori tidak dikenali: ' + data.statusStunting);
  }
};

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
  <Head title="Data Stunting TPK" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <div class="py-2">
        <div class="text-center text-white text-lg font-semibold bg-[#071556] px-4 py-2 rounded-t-xl">
          PETA PERSEBARAN STUNTING
        </div>
        <div class="h-[400px] rounded-b-xl overflow-hidden border border-sidebar-border/70 dark:border-sidebar-border">
          <BadutaMap/>
        </div>
      </div>

      <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
        <div class="flex items-center gap-2">
          <label for="itemsPerPage" class="text-sm text-gray-600">Tampilkan:</label>
          <select v-model="itemsPerPage" id="itemsPerPage" class="border border-orange-500 rounded-lg px-3 py-1 text-sm text-orange-500">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
        </div>

        <div class="flex items-center gap-2">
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
              <th class="px-4 py-2 text-left text-sm">Kategori</th>
              <th class="px-4 py-2 text-left text-sm">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="paginatedStunting.length === 0">
              <td colspan="7" class="text-center py-4 text-gray-500 text-sm">Tidak ada data stunting.</td>
            </tr>
            <tr
              v-for="(data, index) in paginatedStunting"
              :key="data.id"
              class="hover:bg-orange-100  border-t border-orange-100"
            >
              <td class="px-4 py-2 text-sm">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="px-4 py-2 text-sm">{{ data.nik }}</td>
              <td class="px-4 py-2 text-sm">{{ data.nama }}</td>
              <td class="px-4 py-2 text-sm">{{ data.kecamatan }}</td>
              <td class="px-4 py-2 text-sm">{{ data.kelurahan }}</td>
              <td class="px-4 py-2 text-sm">{{ data.statusStunting }}</td>
              <td class="px-4 py-2 text-sm flex items-center">
                <button @click="viewData(data)" class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                  <EyeIcon class="w-5 h-5" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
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
    </div>
  </AppLayout>
</template>

<style scoped>
.hover\:bg-orange-50:hover {
  background-color: #fef2f2; /* Light orange */
}


</style>
