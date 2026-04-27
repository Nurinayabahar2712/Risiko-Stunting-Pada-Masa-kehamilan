<template>
  <div class="detail-method bg-blue-700 min-h-screen p-8 text-white">
    <button @click="goBack" class="mb-6 text-sm underline hover:text-gray-300">
      &larr; Kembali
    </button>

    <h1 class="text-3xl font-bold mb-4">{{ title }}</h1>
    <p class="mb-8 max-w-2xl">{{ description }}</p>

    <div v-if="sop" class="sop bg-blue-600 p-4 rounded-lg max-w-2xl">
      <h2 class="text-xl font-semibold mb-2">SOP (Standard Operating Procedure)</h2>
      <p v-html="sop"></p>
    </div>
  </div>
</template>

<script>
export default {
  computed: {
    method() {
      return this.$route.params.method;  // Mengambil parameter 'method' dari URL
    },
    title() {
      return `${this.method} KB`;  // Menampilkan judul berdasarkan metode
    },
    description() {
      return `Detail informasi tentang ${this.method} KB`;  // Deskripsi berdasarkan metode
    },
    sop() {
      return `SOP untuk metode ${this.method} KB`;  // SOP terkait metode KB
    },
  },
  methods: {
    goBack() {
      // Navigasi kembali menggunakan Inertia
      this.$inertia.visit('/');
    },
  },
};
</script>

<style scoped>
.bg-blue-700 {
  background-color: #1d4ed8;
}
.bg-blue-600 {
  background-color: #2563eb;
}
</style>
