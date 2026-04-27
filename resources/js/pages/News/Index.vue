<script setup lang="ts">
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { PencilIcon, TrashIcon, MagnifyingGlassIcon, PlusCircleIcon } from '@heroicons/vue/24/outline';
import { Inertia } from '@inertiajs/inertia';

interface NewsItem {
  id: number;
  type: 'berita' | 'video' | 'foto';
  title?: string;
  content?: string;
  external_link?: string;
  description?: string;
  videoUrl?: string;
  caption?: string;
  image_url?: string;
}

const { props } = usePage<{ auth: { user: { role: string } }; news: NewsItem[] }>();
const user = props.auth.user;
const news = ref<NewsItem[]>(props.news);

// State untuk modal bantuan
const showModalBantuan = ref(false);
const deskripsi = ref('');
const isAdmin = computed(() => user.role === 'admin');

const searchType = ref<'all' | 'berita' | 'video' | 'foto'>('all');
const searchKeyword = ref('');
const currentPage = ref(1);
const itemsPerPage = ref(10);

const filteredNews = computed(() => {
  return news.value.filter(item => {
    const matchesType = searchType.value === 'all' || item.type === searchType.value;
    const keyword = searchKeyword.value.toLowerCase();
    let matchesKeyword = true;

    if (keyword) {
      if (item.type === 'berita') {
        matchesKeyword =
          (item.title?.toLowerCase().includes(keyword) ?? false) ||
          (item.content?.toLowerCase().includes(keyword) ?? false) ||
          (item.external_link?.toLowerCase().includes(keyword) ?? false);
      } else if (item.type === 'video') {
        matchesKeyword =
          (item.description?.toLowerCase().includes(keyword) ?? false) ||
          (item.videoUrl?.toLowerCase().includes(keyword) ?? false);
      } else if (item.type === 'foto') {
        matchesKeyword = (item.caption?.toLowerCase().includes(keyword) ?? false);
      }
    }
    return matchesType && matchesKeyword;
  });
});

const paginatedNews = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return filteredNews.value.slice(start, start + itemsPerPage.value);
});

const totalPages = computed(() => Math.ceil(filteredNews.value.length / itemsPerPage.value));

function editNews(id: number) {
  Inertia.visit(`/news/${id}/edit`);
}

const showModal = ref(false);
const selectedId = ref<number | null>(null);
const showSuccess = ref(false);

function deleteNews(id: number) {
  selectedId.value = id;
  showModal.value = true;
}

function deleteConfirmed() {
  if (selectedId.value !== null) {
    Inertia.delete(`/news/${selectedId.value}`, {
      onSuccess: () => {
        showSuccess.value = true;
        setTimeout(() => (showSuccess.value = false), 3000);
      },
      onError: () => {
        alert('Gagal menghapus konten');
      }
    });
    selectedId.value = null;
  }
  showModal.value = false;
}

function changePage(page: number) {
  if(page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
  }
}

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

const breadcrumbs = [
  { title: 'Beranda', href: '/dashboard' },
  { title: 'Kelola Konten', href: '/news' },
];
</script>

<template>
  <Head title="Daftar Konten" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6">

      <transition name="fade">
        <div v-if="showSuccess" class="fixed top-6 right-6 bg-orange-600 text-white px-4 py-2 rounded-lg shadow-lg z-50">
          Konten berhasil dihapus!
        </div>
      </transition>

      <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div class="flex items-center gap-2">
          <label for="itemsPerPage" class="text-sm text-gray-600">Tampilkan</label>
          <select v-model="itemsPerPage" id="itemsPerPage" class="border border-orange-500 rounded-lg px-3 py-1 text-sm text-orange-500">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
            <option :value="1000">1000</option>
          </select>
        </div>
        
        <div class="flex items-center gap-2">
          <select id="filterType" v-model="searchType" class="border border-[#FF750F] rounded-lg px-3 py-1 text-sm text-[#FF750F]">
            <option value="all">Semua</option>
            <option value="berita">Berita</option>
            <option value="video">Video</option>
            <option value="foto">Foto</option>
          </select>
        </div>

        <div class="flex items-center gap-2 border border-[#FF750F] rounded-lg px-2 py-1 bg-white">
          <MagnifyingGlassIcon class="w-5 h-5 text-[#FF750F]" />
          <input
            type="text"
            placeholder="Cari konten..."
            v-model="searchKeyword"
            class="w-full border-none outline-none text-sm text-[#37347E] bg-transparent"
          />
        </div>

        <div class="ml-auto">
         <Link href="/news/create" class="flex items-center gap-1 bg-[#071556] text-white text-sm px-3 py-1 rounded-md shadow hover:bg-[#4a4982]">
            <PlusCircleIcon class="w-5 h-5" /> Tambah Konten
          </Link>
        </div>
      </div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"></div>
      <div class="overflow-x-auto w-full border border-[#FF750F] rounded-lg shadow">
        <table class="w-full table-auto">
          <thead class="bg-[#FF750F] text-white">
            <tr>
              <th class="px-4 py-2 text-left text-sm">No</th>
              <th class="px-4 py-2 text-left text-sm">Tipe</th>
              <th class="px-4 py-2 text-left text-sm">Informasi</th>
              <th class="px-4 py-2 text-left text-sm">Tautan / URL</th>
              <th class="px-4 py-2 text-center text-sm">Aksi</th>
            </tr>
          </thead>
          <tbody class="table-min-height">
            <tr v-if="paginatedNews.length === 0" class="h-[200px]">
              <td colspan="5" class="text-center py-4 text-gray-500 text-sm">Tidak ada konten.</td>
            </tr>
            <tr
              v-for="(item, index) in paginatedNews"
              :key="item.id"
              class="hover:bg-[#FFF4E5] border-b border-[#FFB347]"
            >
              <td class="px-4 py-2 text-sm">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="px-4 py-2 text-sm capitalize">{{ item.type }}</td>
              <td class="px-4 py-2 text-sm">
                <template v-if="item.type === 'berita'">
                  <div class="font-semibold">{{ item.title }}</div>
                  <div class="text-gray-600 line-clamp-2">{{ item.content }}</div>
                </template>
                <template v-else-if="item.type === 'video'">
                  <div class="font-semibold">{{ item.description }}</div>
                </template>
                <template v-else-if="item.type === 'foto'">
                  <div class="font-semibold">{{ item.caption }}</div>
                </template>
              </td>
              <td class="px-4 py-2 text-sm underline break-all">
                <template v-if="item.type === 'berita'">
                  <a
                    v-if="item.external_link"
                    :href="item.external_link"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    {{ item.external_link }}
                  </a>
                  <span v-else>-</span>
                </template>
                <template v-else-if="item.type === 'video'">
                  <a
                    v-if="item.videoUrl"
                    :href="item.videoUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    {{ item.videoUrl }}
                  </a>
                  <span v-else>-</span>
                </template>
                <template v-else>-</template>
              </td>
              <td class="px-4 py-2 text-center text-sm">
                <div class="flex justify-center gap-2">
                  <button
                    @click="editNews(item.id)"
                    class="p-1 bg-yellow-500 text-white rounded hover:bg-yellow-600"
                    title="Edit"
                  >
                    <PencilIcon class="w-5 h-5" />
                  </button>
                  <button
                    @click="deleteNews(item.id)"
                    class="p-1 bg-red-500 text-white rounded hover:bg-red-600 ml-2"
                    title="Hapus"
                  >
                    <TrashIcon class="w-5 h-5" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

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
        <span class="px-2 py-1 text-xs bg-[#FF750F] text-white rounded-md font-semibold">{{ currentPage }}</span>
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

    <!-- Tombol Minta Bantuan hanya untuk Admin -->
    <button
      v-if="isAdmin"
      @click="showModalBantuan = true"
      class="fixed bottom-6 right-6 bg-[#071556] hover:bg-purple-700 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg transition-transform duration-300 hover:scale-110"
      title="Minta Bantuan"
      aria-label="Tombol Minta Bantuan"
    >
      <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 3.866-3.582 7-8 7a8.96 8.96 0 01-4.743-1.365L3 19l1.365-5.257A7.974 7.974 0 013 12c0-3.866 3.582-7 8-7s8 3.134 8 7z" />
      </svg>
    </button>

    <!-- Modal Form Permintaan Bantuan -->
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
  </AppLayout>

  <transition name="fade">
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-start justify-center bg-gray-200/50">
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
          <button @click="showModal = false" class="bg-gray-500 text-white text-sm px-4 py-1 rounded-sm hover:bg-gray-600">Batal</button>
          <button @click="deleteConfirmed" class="bg-[#FF750F] text-white text-sm px-4 py-1 rounded-sm hover:bg-[#e66900]">Hapus</button>
        </div>
      </div>
    </div>
  </transition>
</template>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.table-min-height {
  min-height: 200px;
}
</style>