<template>
  <div class="kb-services bg-blue-700 p-8 text-white min-h-screen">
    <h1 class="text-3xl font-bold mb-8">LAYANAN KB DPPKB</h1>

    <section class="mb-10">
      <h2 class="text-xl font-semibold mb-2">Metode Kontrasepsi Jangka Pendek (MKJP)</h2>
      <p class="mb-6 max-w-xl">
        Metode kontrasepsi yang digunakan untuk menunda kehamilan dalam jangka waktu pendek.
      </p>
      <div class="grid grid-cols-2 gap-6 max-w-xl">
        <div
          class="card cursor-pointer bg-white text-blue-700 rounded-lg p-6 shadow-md hover:shadow-lg transition"
          @click="goToDetail('pil-kb')"
        >
          <h3 class="text-xl font-bold mb-2">Pil KB</h3>
          <p>Obat berupa pil yang mengandung hormon untuk mencegah kehamilan.</p>
        </div>
        <div
          class="card cursor-pointer bg-white text-blue-700 rounded-lg p-6 shadow-md hover:shadow-lg transition"
          @click="goToDetail('suntik-kb')"
        >
          <h3 class="text-xl font-bold mb-2">Suntik KB</h3>
          <p>Suntikan yang diberikan secara berkala untuk mencegah kehamilan.</p>
        </div>
      </div>
    </section>

    <section>
      <h2 class="text-xl font-semibold mb-2">Metode Kontrasepsi Jangka Panjang (MKJP)</h2>
      <p class="mb-6 max-w-xl">
        Metode kontrasepsi yang digunakan untuk menunda kehamilan dalam jangka waktu panjang.
      </p>
      <div class="grid grid-cols-2 gap-6 max-w-xl">
        <div
          class="card cursor-pointer bg-white text-blue-700 rounded-lg p-6 shadow-md hover:shadow-lg transition"
          @click="goToDetail('implan')"
        >
          <h3 class="text-xl font-bold mb-2">Implan</h3>
          <p>Alat kontrasepsi berupa batang kecil yang ditanam di bawah kulit.</p>
        </div>
        <div
          class="card cursor-pointer bg-white text-blue-700 rounded-lg p-6 shadow-md hover:shadow-lg transition"
          @click="goToDetail('akdr-iud')"
        >
          <h3 class="text-xl font-bold mb-2">AKDR/IUD</h3>
          <p>Alat kontrasepsi yang dimasukkan ke dalam rahim untuk mencegah kehamilan.</p>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: "KbServices",
  methods: {
    goToDetail(method) {
      // Menggunakan Inertia untuk melakukan navigasi ke halaman detail
      this.$inertia.visit(`/detail/${method}`);
    },
  },
};
</script>

<style scoped>
.bg-blue-700 {
  background-color: #1d4ed8; /* biru */
}
</style>
