<script setup lang="ts">
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia';
import { EyeIcon, MagnifyingGlassIcon, TrashIcon } from '@heroicons/vue/24/outline';
import { UserPlusIcon } from '@heroicons/vue/24/solid';

interface Pandugenre {
  nik: string;
  nama: string;
  kecamatan: string;
  kelurahan: string;
}

interface User {
  role: string;
}

interface Props {
  pandugenres: Pandugenre[];
  auth: {
    user: User;
  };
}

const { props } = usePage<Props>();
const pandugenres = ref<Pandugenre[]>(Array.isArray(props.pandugenres) ? props.pandugenres : []);
const search = ref('');
const itemsPerPage = ref(10);
const currentPage = ref(1);
const showModalBantuan = ref(false);
const deskripsi = ref('');

const user = props.auth.user;
const isAdmin = user.role === 'admin';

const filteredPandugenres = computed(() => {
  const keyword = search.value.toLowerCase();
  return pandugenres.value.filter((data) => {
    return (
      data.nik.toLowerCase().includes(keyword) ||
      data.nama.toLowerCase().includes(keyword) ||
      data.kecamatan.toLowerCase().includes(keyword) ||
      data.kelurahan.toLowerCase().includes(keyword)
    );
  });
});

const paginatedPandugenres = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return filteredPandugenres.value.slice(start, start + itemsPerPage.value);
});

const totalPages = computed(() => Math.ceil(filteredPandugenres.value.length / itemsPerPage.value));

const changePage = (page: number) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
  }
};

const viewDetails = (nik: string) => {
  Inertia.visit(`/pandu-genre/${nik}`);
};

const showModalHapus = ref(false);
const dataUntukDihapus = ref<string | null>(null);

const konfirmasiHapus = (nik: string) => {
  dataUntukDihapus.value = nik;
  showModalHapus.value = true;
};

const hapusSekarang = () => {
  if (!dataUntukDihapus.value) return;
  Inertia.delete(`/pandu-genre/${dataUntukDihapus.value}`, {
    onSuccess: () => {
      alert('Data berhasil dihapus.');
      showModalHapus.value = false;
      dataUntukDihapus.value = null;
    },
    onError: () => {
      alert('Terjadi kesalahan saat menghapus.');
      showModalHapus.value = false;
    },
  });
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
  <Head title="Pandu Genre" />
  <AppLayout :breadcrumbs="[
    { title: 'Beranda', href: '/dashboard' },
    { title: 'Pandu Genre', href: '/pandu-genre' }
  ]">
    <div class="p-6">
      <!-- Filter dan Tambah -->
      <div class="flex justify-between mb-2">
        <div class="flex items-center gap-2">
          <label for="itemsPerPage" class="text-sm text-gray-600">Tampilkan</label>
          <select v-model="itemsPerPage" id="itemsPerPage" class="border border-orange-500 rounded-lg px-3 py-1 text-sm text-orange-500">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>
        <div class="flex items-center gap-2">
          <div class="flex items-center border border-orange-500 rounded-lg px-2 py-1 bg-white">
            <MagnifyingGlassIcon class="w-5 h-5 text-neutral-400" />
            <input v-model="search" type="text" placeholder="Cari..." class="w-full border-none outline-none text-sm text-neutral-700 bg-transparent" />
          </div>
          <Link href="/pandu-genre/create" class="flex items-center gap-2 bg-[#071556] text-white text-sm px-4 py-1 rounded-md shadow hover:bg-[#1f1e5e]">
            <UserPlusIcon class="w-5 h-5" /> Tambah Data
          </Link>
        </div>
      </div>

      <!-- Tabel -->
      <div class="overflow-x-auto border border-orange-100 rounded-lg shadow">
        <table class="min-w-full">
          <thead class="bg-orange-500 text-white">
            <tr>
              <th class="px-4 py-2 text-left text-sm">No</th>
              <th class="px-4 py-2 text-left text-sm">NIK</th>
              <th class="px-4 py-2 text-left text-sm">Nama</th>
              <th class="px-4 py-2 text-left text-sm">Kecamatan</th>
              <th class="px-4 py-2 text-left text-sm">Kelurahan</th>
              <th class="px-4 py-2 text-left text-sm">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="paginatedPandugenres.length === 0">
              <td colspan="6" class="text-center py-4 text-gray-500 text-sm">Tidak ada data.</td>
            </tr>
            <tr v-for="(data, index) in paginatedPandugenres" :key="data.nik" class="hover:bg-orange-100 border-t border-orange-100">
              <td class="px-4 py-2 text-sm">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="px-4 py-2 text-sm">{{ data.nik }}</td>
              <td class="px-4 py-2 text-sm">{{ data.nama }}</td>
              <td class="px-4 py-2 text-sm">{{ data.kecamatan }}</td>
              <td class="px-4 py-2 text-sm">{{ data.kelurahan }}</td>
              <td class="px-4 py-2 text-sm">
                <div class="flex items-center">
                  <button @click="viewDetails(data.nik)" class="p-1 bg-blue-500 text-white rounded hover:bg-blue-600" title="Detail">
                    <EyeIcon class="w-4 h-4" />
                  </button>
                  <button @click="konfirmasiHapus(data.nik)" class="p-1 bg-red-500 text-white rounded hover:bg-red-600 ml-2" title="Hapus">
                    <TrashIcon class="w-4 h-4" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Modal Konfirmasi Hapus -->
      <transition name="fade">
        <div v-if="showModalHapus" class="fixed inset-0 flex items-center justify-center bg-black/30 z-50">
          <div class="bg-white border border-[#FF750F] rounded-xl shadow-lg p-4 w-full max-w-sm text-center mt-10">
        <div class="flex justify-center mb-1">
          <div class="bg-white rounded-full p-2 ">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#FF750F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M12 2a10 10 0 1 1 0 20 10 10 0 0 1 0-20z" />
            </svg>
          </div>
        </div>
        <h2 class="text-xl font-bold text-[#FF750F] mb-4">Konfirmasi Hapus</h2>
        <p class="text-black text-sm mb-1">Apakah Anda yakin ingin menghapus konten ini?</p>
        <div class="flex justify-center gap-3">
              <button @click="hapusSekarang"class="bg-[#FF750F] text-white text-sm px-4 py-1 rounded-sm hover:bg-[#e66900]">Hapus</button>
              <button @click="showModalHapus = false" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</button>
            </div>
          </div>
        </div>
      </transition>

      <!-- Tombol Bantuan -->
      <button v-if="isAdmin" @click="showModalBantuan = true" class="fixed bottom-6 right-6 bg-[#071556] hover:bg-purple-700 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 3.866-3.582 7-8 7a8.96 8.96 0 01-4.743-1.365L3 19l1.365-5.257A7.974 7.974 0 013 12c0-3.866 3.582-7 8-7s8 3.134 8 7z" />
        </svg>
      </button>

      <!-- Modal Bantuan -->
      <transition name="fade">
        <div v-if="showModalBantuan" class="fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-50">
          <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full">
            <h2 class="text-lg font-bold mb-4 text-gray-700">Permintaan Bantuan</h2>
            <textarea v-model="deskripsi" rows="4" class="w-full p-2 border rounded mb-4" placeholder="Jelaskan kebutuhan bantuan Anda..."></textarea>
            <div class="flex justify-end gap-3">
              <button @click="showModalBantuan = false" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Batal</button>
              <button @click="submitBantuan" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Kirim</button>
            </div>
          </div>
        </div>
      </transition>
    </div>
  </AppLayout>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
