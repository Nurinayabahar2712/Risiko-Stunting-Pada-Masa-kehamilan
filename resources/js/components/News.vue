<template>
  <div class="bg-white p-5 mt-20 mb-30">
    <h2 class="text-[#071556] text-3xl text-center font-bold mb-6">Berita Terbaru</h2>

    <!-- Menu Tabs -->
    <div class="flex justify-center gap-4 mb-6">
      <button
        class="px-4 py-2 rounded-full font-semibold"
        :class="activeTab === 'berita' ? 'bg-[#071556] text-white' : 'bg-gray-200 text-gray-600'"
        @click="activeTab = 'berita'"
      >Berita</button>

      <button
        class="px-4 py-2 rounded-full font-semibold"
        :class="activeTab === 'video' ? 'bg-[#071556] text-white' : 'bg-gray-200 text-gray-600'"
        @click="activeTab = 'video'"
      >Video</button>

      <button
        class="px-4 py-2 rounded-full font-semibold"
        :class="activeTab === 'foto' ? 'bg-[#071556] text-white' : 'bg-gray-200 text-gray-600'"
        @click="activeTab = 'foto'"
      >Foto</button>
    </div>

    <!-- Tab Berita -->
    <div v-if="activeTab === 'berita'" class="overflow-x-auto w-full">
      <div class="flex gap-4 min-w-max">
        <div
          v-for="item in beritaItems"
          :key="item.id"
          class="flex-shrink-0 w-64 p-4"
        >
          <div
            class="bg-white rounded-lg shadow-md cursor-pointer hover:shadow-lg transition"
            @click="goToDetail(item)"
          >
            <h3 class="text-[#071556] font-semibold text-lg mb-2 truncate">{{ item.title }}</h3>
            <p class="text-[#071556] text-sm line-clamp-3">{{ item.content }}</p>
            <div v-if="item.image" class="mt-4">
              <img
                :src="`/storage/${item.image}`"
                alt="Gambar Berita"
                class="w-full h-36 object-cover rounded-lg"
              />
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab Video -->
    <div v-if="activeTab === 'video'" class="overflow-x-auto w-full">
      <div class="flex gap-4 min-w-max">
        <div v-if="videoItems.length === 0" class="flex items-center justify-center w-full h-64">
          <p class="text-gray-500">Tidak ada video tersedia.</p>
        </div>

        <div
          v-for="item in videoItems"
          :key="item.id"
          class="flex-shrink-0 w-64 p-4"
        >
          <div
            class="bg-white rounded-lg shadow-md cursor-pointer hover:shadow-lg transition"
            @click="goToVideo(item)"
          >
            <h3 class="text-[#071556] font-semibold text-lg mb-2 truncate">{{ item.description || 'Video' }}</h3>
            <div class="relative w-full h-36">
              <img
                v-if="getVideoThumbnail(item)"
                :src="getVideoThumbnail(item)"
                alt="Thumbnail Video"
                class="w-full h-full object-cover rounded-lg"
              />
              <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center rounded-lg">
                <span class="text-gray-500 text-sm">Thumbnail tidak tersedia</span>
              </div>
              <div class="absolute top-0 left-0 w-full h-full bg-black bg-opacity-30 flex items-center justify-center rounded-lg">
                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M8 5v14l11-7z" />
                </svg>
              </div>
            </div>
            <p v-if="item.caption" class="text-[#071556] text-xs mt-2 px-2 pb-2 line-clamp-2">{{ item.caption }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab Foto -->
    <div v-if="activeTab === 'foto'" class="overflow-x-auto w-full">
      <div class="flex gap-4 min-w-max">
        <div
          v-for="item in fotoItems"
          :key="item.id"
          class="flex-shrink-0 w-64 p-4"
        >
          <div
            class="bg-white rounded-lg shadow-md cursor-pointer hover:shadow-lg transition"
            @click="goToDetail(item)"
          >
            <h3 class="text-[#071556] font-semibold text-lg mb-2 truncate">{{ item.caption || 'Foto' }}</h3>
            <img
              :src="`/storage/${item.image}`"
              alt="Foto"
              class="w-full h-36 object-cover rounded-lg"
            />
            <p class="text-[#071556] text-sm mt-2 line-clamp-2">{{ item.description || '' }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';
import { Inertia } from '@inertiajs/inertia';

interface NewsItem {
  id: number;
  type: string;
  title?: string;
  content?: string;
  image?: string;
  videoUrl?: string;
  description?: string;
  caption?: string;
  platform?: string;
  external_link?: string;
}

const props = defineProps<{ items: NewsItem[] }>();
const activeTab = ref<'berita' | 'video' | 'foto'>('berita');

const beritaItems = computed(() => props.items.filter(item => item.type === 'berita' && item.content?.trim()));
const videoItems = computed(() => props.items.filter(item => item.type === 'video' && item.videoUrl?.trim()));
const fotoItems = computed(() => props.items.filter(item => item.type === 'foto' && item.image?.trim()));

function getEmbedUrl(videoUrl: string | undefined, platform: string | undefined) {
  if (!videoUrl || !platform) return null;
  try {
    const url = videoUrl.trim();
    const platformLower = platform.toLowerCase();
    switch (platformLower) {
      case 'youtube': {
        const youtubeRegex = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/;
        const match = url.match(youtubeRegex);
        return match ? `https://www.youtube.com/embed/${match[1]}` : null;
      }
      case 'facebook':
        return `https://www.facebook.com/plugins/video.php?href=${encodeURIComponent(url)}`;
      case 'instagram': {
        const parts = url.split('/').filter(Boolean);
        return parts.length > 0 ? `https://www.instagram.com/p/${parts.pop()}/embed/` : null;
      }
      case 'tiktok': {
        const parts = url.split('/').filter(Boolean);
        return parts.length > 0 ? `https://www.tiktok.com/embed/v2/${parts.pop()}` : null;
      }
      default:
        return null;
    }
  } catch (err) {
    return null;
  }
}

function getVideoThumbnail(item: NewsItem) {
  const url = item.videoUrl;
  const platform = item.platform?.toLowerCase();
  if (!url || !platform) return null;
  switch (platform) {
    case 'youtube': {
      const match = url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/);
      return match ? `https://img.youtube.com/vi/${match[1]}/hqdefault.jpg` : null;
    }
    default:
      return '/placeholder-video.jpg';
  }
}

function goToVideo(item: NewsItem) {
  if (item.videoUrl) {
    window.open(item.videoUrl, '_blank');
  }
}

function goToDetail(item: NewsItem) {
  if (item.external_link) {
    window.open(item.external_link, '_blank');
  } else {
    Inertia.visit(`/news/${item.id}`);
  }
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.overflow-x-auto {
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
}
.overflow-x-auto::-webkit-scrollbar {
  display: none;
}
</style>
