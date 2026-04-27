<script setup lang="ts">
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import { ArrowRightIcon, ArrowLeftIcon } from '@heroicons/vue/24/outline';

import 'swiper/css/bundle';

// Daftar gambar slider
const images = [
  '/1.svg',
  '/2.svg',
  '/3.svg',
  '/4.svg',
];
</script>

<template>
  <div class="w-full overflow-hidden shadow-lg relative">
    <Swiper
      :modules="[Navigation, Pagination, Autoplay]"
      :slides-per-view="1"
      :space-between="10"
      :loop="true"
      :autoplay="{ delay: 4000, disableOnInteraction: false }"
      :navigation="{
        nextEl: '.swiper-button-next-custom',
        prevEl: '.swiper-button-prev-custom',
      }"
      :pagination="{ clickable: true }"
      :breakpoints="{
        640: { slidesPerView: 1 },
        768: { slidesPerView: 1 },
        1024: { slidesPerView: 1 },
      }"
      class="w-full"
    >
      <!-- Gambar Slide -->
      <SwiperSlide v-for="(img, index) in images" :key="index">
       <img
  :src="img"
  alt="Slide Image"
  class="w-full h-auto max-h-[620px] object-contain transition-all duration-700"
  loading="lazy"
/>
      </SwiperSlide>

      <!-- Tombol Navigasi Kustom -->
      <div
        class="swiper-button-prev-custom absolute top-1/2 left-2 sm:left-4 -translate-y-1/2 z-10 bg-white/60 hover:bg-white p-1.5 sm:p-2 rounded-full cursor-pointer shadow-md transition-transform transform hover:scale-110 duration-300"
      >
        <ArrowLeftIcon class="h-4 w-4 sm:h-5 sm:w-5 text-gray-800" />
      </div>
      <div
        class="swiper-button-next-custom absolute top-1/2 right-2 sm:right-4 -translate-y-1/2 z-10 bg-white/60 hover:bg-white p-1.5 sm:p-2 rounded-full cursor-pointer shadow-md transition-transform transform hover:scale-110 duration-300"
      >
        <ArrowRightIcon class="h-4 w-4 sm:h-5 sm:w-5 text-gray-800" />
      </div>
    </Swiper>
  </div>
</template>

<style scoped>
.swiper-pagination-bullet {
  background: white;
  opacity: 0.7;
}
.swiper-pagination-bullet-active {
  background: #2563eb; /* blue-600 */
  opacity: 1;
}
</style>
