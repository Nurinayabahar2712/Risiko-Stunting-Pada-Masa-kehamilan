<script lang="ts" setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps<{
  nik: string;
}>();

const form = useForm({
  nik: props.nik,
  tanggal_kunjungan: '',
  berat_badan: '',
  panjang_badan: '',
  lingkar_kepala: '',
  lingkar_lengan: ''
});

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Tambah Kunjungan', href: '/kunjungan/create' }
];

const errors = ref<string[]>([]);

const submitForm = () => {
  form.post('/pandu-genre/kunjungan', {
    onSuccess: () => {
      window.location.href = `/pandu-genre/${form.nik}`;
    },
    onError: () => {
      errors.value = Object.values(form.errors).flat();
    }
  });
};
</script>

<template>
  <Head title="Tambah Kunjungan" />
  <AppLayout :breadcrumbs="breadcrumbs">
     <div class="bg-white shadow-md border border-orange-300 rounded-lg p-16 m-8">
      <h2 class="mb-6 text-xl font-semibold text-gray-800">Tambah Kunjungan</h2>

      <div v-if="errors.length" class="mb-4 rounded bg-red-100 p-4 text-sm text-red-700">
        <ul class="list-disc pl-5">
          <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
        </ul>
      </div>

      <form @submit.prevent="submitForm" class="space-y-4">
        <input type="hidden" v-model="form.nik" />

        <div>
          <label for="tanggal_kunjungan" class="block text-sm font-medium mb-1">Tanggal Kunjungan</label>
          <input
            v-model="form.tanggal_kunjungan"
            type="date"
            id="tanggal_kunjungan"
            required
            class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition"
          />
        </div>

        <div>
          <label for="berat_badan" class="block text-sm font-medium mb-1">Berat Badan (kg)</label>
          <input
            v-model="form.berat_badan"
            type="number"
            id="berat_badan"
            min="0"
            required
            class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition"
          />
        </div>

        <!-- <div>
          <label for="tinggi_badan" class="block text-sm font-medium mb-1">Tinggi Badan (cm)</label>
          <input
            v-model="form.tinggi_badan"
            type="number"
            id="tinggi_badan"
            min="0"
            required
            class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition"
          />
        </div> -->

        <div>
          <label for="panjang_badan" class="block text-sm font-medium mb-1">Panjang Badan (cm)</label>
          <input
            v-model="form.panjang_badan"
            type="number"
            id="panjang_badan"
            min="0"
            required
            class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition"
          />
        </div>

        <div>
          <label for="lingkar_kepala" class="block text-sm font-medium mb-1">Lingkar Kepala (cm)</label>
          <input
            v-model="form.lingkar_kepala"
            type="number"
            id="lingkar_kepala"
            min="0"
            required
            class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition"
          />
        </div>

        <div>
          <label for="lingkar_lengan" class="block text-sm font-medium mb-1">Lingkar Lengan (cm)</label>
          <input
            v-model="form.lingkar_lengan"
            type="number"
            id="lingkar_lengan"
            min="0"
            required
            class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition"
          />
        </div>

        <div class="pt-4">
          <button
            type="submit"
            class="bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold px-5 py-1 rounded-lg shadow hover:shadow-lg hover:from-blue-700 hover:to-blue-800 transition duration-300 ease-in-out transform hover:-translate-y-0.5"
          >
            Simpan Data
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
.animate-fade-in {
  animation: fadeIn 1s ease-in;
}
</style>