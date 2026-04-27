<template>
  <Head title="Daftar Permintaan Bantuan" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6">
      <!-- Filter dan pencarian -->
      <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
        <!-- Tampilkan -->
        <div class="flex items-center gap-2">
          <label for="itemsPerPage" class="text-sm text-gray-600">Tampilkan</label>
          <select
            v-model="itemsPerPage"
            id="itemsPerPage"
            class="border border-orange-500 rounded-lg px-3 py-1 text-sm text-orange-500"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
            <option :value="1000">1000</option>
          </select>
        </div>

        <!-- Cari -->
        <div class="flex items-center gap-2">
          <div class="flex items-center border border-orange-500 rounded-lg px-2 py-1 bg-white gap-2">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="w-5 h-5 text-neutral-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2"
            >
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103 10.5a7.5 7.5 0 0013.65 6.15z" />
            </svg>
            <input
              v-model="search"
              placeholder="Cari..."
              class="w-full border-none outline-none text-sm text-neutral-700 bg-transparent"
            />
          </div>

          <!-- Semua Kategori (Status) -->
          <select
            v-model="searchStatus"
            class="border border-orange-500 rounded-lg px-3 py-1 text-sm text-orange-500 w-48"
          >
            <option value="">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="diproses">Diproses</option>
            <option value="selesai">Selesai</option>
          </select>
        </div>
      </div>

      <!-- Tabel bantuan -->
      <div class="overflow-x-auto border border-orange-100 rounded-lg shadow">
        <table class="min-w-full">
          <thead class="bg-orange-500 text-white">
            <tr>
              <th class="px-4 py-2 text-left text-sm">NIK</th>
              <th class="px-4 py-2 text-left text-sm">Deskripsi</th>
              <th class="px-4 py-2 text-left text-sm">Status</th>
              <th class="px-4 py-2 text-center text-sm">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="paginatedBantuan.length === 0">
              <td colspan="5" class="text-center py-4 text-gray-500 text-sm">Tidak ada permintaan bantuan.</td>
            </tr>
            <tr
              v-for="(bantuan, index) in paginatedBantuan"
              :key="bantuan.id"
              class="hover:bg-orange-100 border-t border-orange-100"
            >
              <td class="px-4 py-2 text-sm">{{ bantuan.user_nik }}</td>
              <td class="px-4 py-2 text-sm">{{ bantuan.deskripsi }}</td>
              <td class="px-4 py-2 text-sm capitalize font-semibold text-orange-600">{{ bantuan.status }}</td>
              <td class="px-4 py-2 text-sm text-center">
                <select
                  v-model="bantuan.status"
                  @change="updateStatus(bantuan.id, bantuan.status)"
                  class="border border-orange-500 rounded px-2 py-1 text-sm text-orange-600"
                >
                  <option value="pending">Pending</option>
                  <option value="diproses">Diproses</option>
                  <option value="selesai">Selesai</option>
                </select>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="flex justify-end items-center gap-1 p-2">
        <button
          @click="changePage(currentPage - 1)"
          :disabled="currentPage === 1"
          class="px-2 py-1 text-xs bg-gray-800 text-white rounded-md disabled:opacity-50"
        >
          &laquo;
        </button>
        <button
          v-if="currentPage > 1"
          @click="changePage(currentPage - 1)"
          class="px-2 py-1 text-xs bg-gray-700 text-white rounded-md"
        >
          {{ currentPage - 1 }}
        </button>
        <span
          class="px-2 py-1 text-xs bg-orange-600 text-white rounded-md font-semibold"
        >
          {{ currentPage }}
        </span>
        <button
          v-if="currentPage < totalPages"
          @click="changePage(currentPage + 1)"
          class="px-2 py-1 text-xs bg-gray-700 text-white rounded-md"
        >
          {{ currentPage + 1 }}
        </button>
        <button
          @click="changePage(currentPage + 1)"
          :disabled="currentPage === totalPages"
          class="px-2 py-1 text-xs bg-gray-800 text-white rounded-md disabled:opacity-50"
        >
          &raquo;
        </button>
      </div>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { BreadcrumbItem } from '@/types';
import { Inertia } from '@inertiajs/inertia';
import { defineProps } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

interface Bantuan {
  id: number;
  user_nik: string;
  deskripsi: string;
  status: string;
  user?: {
    name?: string;
  };
}

const props = defineProps<{ bantuanRequests: Bantuan[] }>();

const search = ref('');
const searchStatus = ref('');
const itemsPerPage = ref(10);
const currentPage = ref(1);

const filteredBantuan = computed(() => {
  return props.bantuanRequests.filter((b) => {
    const keyword = search.value.toLowerCase();
    const statusFilter = searchStatus.value.toLowerCase();

    const matchSearch =
      b.deskripsi.toLowerCase().includes(keyword) ||
      b.user?.name?.toLowerCase().includes(keyword) ||
      b.user_nik.includes(keyword);

    const matchStatus = statusFilter === '' || b.status.toLowerCase() === statusFilter;

    return matchSearch && matchStatus;
  });
});

const totalPages = computed(() =>
  Math.ceil(filteredBantuan.value.length / itemsPerPage.value)
);

const paginatedBantuan = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return filteredBantuan.value.slice(start, start + itemsPerPage.value);
});

function changePage(page: number) {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
  }
}

function updateStatus(id: number, status: string) {
  Inertia.put(`/superadmin/bantuan/${id}/status`, { status }, {
    preserveScroll: true,
    onSuccess: () => {
      alert('Status berhasil diperbarui');
    },
  });
}

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Beranda', href: '/dashboard' },
  { title: 'Daftar Permintaan Bantuan', href: '/superadmin' },
];
</script>

<style scoped></style>
