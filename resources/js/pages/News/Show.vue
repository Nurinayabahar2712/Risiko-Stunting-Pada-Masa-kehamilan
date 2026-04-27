<script setup>
import { Inertia } from '@inertiajs/inertia';

defineProps({
  news: Object
});

const goBack = () => {
  Inertia.visit('/');
};
</script>

<template>
  <div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-[#37347E] mb-4">{{ news.title }}</h1>

    <p v-if="!news.external_link" class="text-[#37347E] mb-6 whitespace-pre-line">{{ news.content }}</p>

    <div v-if="news.external_link" class="mb-6">
      <a
        :href="news.external_link"
        target="_blank"
        class="text-blue-600 underline"
      >
        Buka Berita Asli
      </a>
    </div>

    <div v-if="news.image && !news.external_link" class="mb-6">
      <img :src="`/storage/${news.image}`" alt="Gambar Berita" class="w-full rounded-lg" />
    </div>

    <div v-if="news.videoUrl && !news.external_link" class="mb-6">
      <iframe
        :src="`https://www.youtube.com/embed/${news.videoUrl}`"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen
        class="w-full aspect-video rounded-lg"
      ></iframe>
    </div>

   <button
  @click="goBack"
  class="mt-4 px-4 py-2 bg-[#071556] text-white rounded hover:bg-[#2c2d63]"
>
  Kembali ke Beranda
</button>
  </div>
</template>
