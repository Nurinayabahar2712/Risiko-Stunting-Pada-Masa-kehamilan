<script setup lang="ts">
import { ref } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import axios from 'axios';

interface Props {
  method: string;
}

interface UserData {
  nama: string;
  alamat: string;
  jenis_kelamin: string;
  no_hp: string;
}

const props = defineProps<Props>();

const showModal = ref(false);
const nikInput = ref('');
const loading = ref(false);
const userData = ref<UserData | null>(null);
const selectedLayanan = ref('');
const errorMessage = ref('');
const successMessage = ref('');

const title = `Detail ${props.method} KB`;
const description = `Informasi detail mengenai metode ${props.method} KB.`;
const sop = `SOP untuk metode ${props.method} KB.`;

// Fungsi cari NIK di backend
async function cariNik() {
  errorMessage.value = '';
  successMessage.value = '';
  userData.value = null;

  if (!nikInput.value) {
    errorMessage.value = 'Mohon masukkan NIK terlebih dahulu.';
    return;
  }

  loading.value = true;
  try {
    const response = await axios.post('/layanan-kb/cari-nik', { nik: nikInput.value });
    userData.value = response.data;
  } catch (error: unknown) {
    if (axios.isAxiosError(error) && error.response) {
      errorMessage.value = (error.response.data as any).message || 'NIK tidak ditemukan';
    } else if (error instanceof Error) {
      errorMessage.value = error.message;
    } else {
      errorMessage.value = 'NIK tidak ditemukan';
    }
    userData.value = null;
  } finally {
    loading.value = false;
  }
}

// Fungsi submit form ke backend
function submitForm() {
  errorMessage.value = '';
  successMessage.value = '';

  if (!userData.value) {
    errorMessage.value = 'Silakan cari NIK terlebih dahulu.';
    return;
  }
  if (!selectedLayanan.value) {
    errorMessage.value = 'Pilih metode layanan KB.';
    return;
  }

  Inertia.post('/layanan-kb/simpan', {
    penduduk_nik: nikInput.value,
    metode_kb: selectedLayanan.value,
    metode: props.method,
  }, {
    onSuccess: () => {
      successMessage.value = 'Data Anda telah dikirim. Silakan hubungi 0823937737373.';
      showModal.value = false;
      nikInput.value = '';
      userData.value = null;
      selectedLayanan.value = '';
    },
    onError: (errors: any) => {
      errorMessage.value = errors.message || 'Terjadi kesalahan.';
    },
  });
}

function goBack() {
  Inertia.visit('/layanankb');
}
</script>

<template>
  <div class="detail-method bg-blue-700 min-h-screen p-8 text-white" >
    <button @click="goBack" class="mb-6 text-sm underline hover:text-gray-300">
      &larr; Kembali
    </button>

    <h1 class="text-3xl font-bold mb-4">{{ title }}</h1>
    <p class="mb-8 max-w-2xl">{{ description }}</p>

    <div class="sop bg-blue-600 p-4 rounded-lg max-w-2xl mb-8">
      <h2 class="text-xl font-semibold mb-2">SOP (Standard Operating Procedure)</h2>
      <p>{{ sop }}</p>
    </div>

    <button @click="showModal = true" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded">
      Dapatkan Layanan
    </button>

    <div v-if="showModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
      <div class="bg-white text-black rounded-lg p-6 max-w-md w-full relative">
        <button @click="showModal = false" class="absolute top-2 right-3 text-xl font-bold">&times;</button>

        <h3 class="text-xl font-semibold mb-4">Form Layanan KB</h3>

        <div class="mb-4">
          <label for="nik" class="block mb-1 font-medium">NIK</label>
          <input
            id="nik"
            v-model="nikInput"
            type="text"
            class="w-full border px-3 py-2 rounded"
            placeholder="Masukkan NIK"
          />
          <button
            @click.prevent="cariNik"
            :disabled="loading"
            class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded"
          >
            {{ loading ? 'Mencari...' : 'Cari NIK' }}
          </button>
          <p v-if="errorMessage" class="text-red-600 mt-1">{{ errorMessage }}</p>
        </div>

        <div v-if="userData" class="mb-4 space-y-1">
          <p><strong>Nama:</strong> {{ userData.nama }}</p>
          <p><strong>Alamat:</strong> {{ userData.alamat }}</p>
          <p><strong>Jenis Kelamin:</strong> {{ userData.jenis_kelamin }}</p>
          <p><strong>No HP:</strong> {{ userData.no_hp }}</p>
        </div>

        <div class="mb-4">
          <label for="layanan" class="block mb-1 font-medium">Pilih Metode Layanan KB</label>
          <select
            id="layanan"
            v-model="selectedLayanan"
            class="w-full border px-3 py-2 rounded"
          >
            <option value="" disabled>Pilih metode layanan</option>
            <option value="pil-kb">Pil KB</option>
            <option value="suntik-kb">Suntik KB</option>
            <option value="implan">Implan</option>
            <option value="akdr-iud">AKDR/IUD</option>
          </select>
        </div>

        <button
          @click.prevent="submitForm"
          class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded w-full"
        >
          Kirim
        </button>

        <p v-if="successMessage" class="mt-3 text-green-600 font-semibold">{{ successMessage }}</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
.animate-fade-in {
  animation: fadeIn 1s ease-in;
}
.bg-blue-700 {
  background-color: #1d4ed8;
}
.bg-blue-600 {
  background-color: #2563eb;
}
</style>
