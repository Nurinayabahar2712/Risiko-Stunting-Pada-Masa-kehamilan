<script lang="ts" setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Tambah Data Pandu Genre', href: '/pandu-genre/create' },
];
const emptyFields: string[] = [];
const negativeFields: string[] = [];
const step = ref(1)
const showConfirmation = ref(false)
const badutaData = ref(null)

const searchNIK = ref('')
const error = ref('')
const allowContinue = ref(false)

// Pesan error validasi form
const validationError = ref('')

const form = useForm({
  nik: '',
  berat_badan: '',
  tinggi_badan: '', // Note: Di HTML anda pakai panjang_badan, pastikan sinkron dengan backend
  panjang_badan: '',
  lingkar_kepala: '',
  lingkar_lengan: ''
})

const checkNIK = async () => {
  error.value = ''
  try {
    const response = await fetch(`/check-baduta/${searchNIK.value}`)

    if (!response.ok) {
      const data = await response.json()
      error.value = data.message || 'Terjadi kesalahan saat mencari NIK.'
      return
    }

    const data = await response.json()
    if (!data.exists) {
      error.value = 'NIK tidak ditemukan atau bukan kategori Baduta.'
      return
    }

    badutaData.value = data.baduta
    form.nik = data.baduta.nik

    if (!data.baduta.stunting) {
      showConfirmation.value = true
    } else {
      allowContinue.value = true
      step.value = 2
    }
  } catch (err) {
    error.value = 'Gagal terhubung ke server.'
  }
}

const confirmNonStunting = () => {
  showConfirmation.value = false
  allowContinue.value = true
  step.value = 2
}

// --- FUNGSI SUBMIT DENGAN VALIDASI ---
const submit = () => {
  validationError.value = ''; // Reset error


  // Cek field satu per satu (sesuaikan dengan input di HTML)
  if (!form.berat_badan) emptyFields.push('Berat Badan');
  if (!form.panjang_badan) emptyFields.push('Panjang Badan');
  if (!form.lingkar_lengan) emptyFields.push('Lingkar Lengan');
  if (!form.lingkar_kepala) emptyFields.push('Lingkar Kepala');

  // Jika ada yang kosong, stop dan munculkan alert
  if (emptyFields.length > 0) {
    const message = 'Mohon lengkapi data berikut sebelum menyimpan:\n- ' + emptyFields.join('\n- ');
    alert(message); // Munculkan popup browser
    validationError.value = 'Harap lengkapi semua kolom form.'; // Munculkan teks merah di atas tombol
    return; // STOP eksekusi, jangan kirim ke server
  }
  // --- CEK 2: APAKAH MINUS? ---
  // Kita cek nilainya apakah kurang dari 0
  if (Number(form.berat_badan) < 0) negativeFields.push('Berat Badan');
  if (Number(form.panjang_badan) < 0) negativeFields.push('Panjang Badan');
  if (Number(form.lingkar_lengan) < 0) negativeFields.push('Lingkar Lengan');
  if (Number(form.lingkar_kepala) < 0) negativeFields.push('Lingkar Kepala');

  // Jika ada yang minus, stop dan beri peringatan
  if (negativeFields.length > 0) {
    const message = 'Data berikut tidak boleh bernilai mines (negatif):\n- ' + negativeFields.join('\n- ');
    alert(message); // Munculkan Popup
    validationError.value = 'Terdapat nilai mines yang tidak valid.';
    return; // STOP DISINI (Jangan lanjut simpan)
  }
  // Jika semua terisi, baru kirim
  form.post('/pandu-genre', {
    onSuccess: () => {
      router.visit('/pandu-genre')
    },
    onError: (errors) => {
       // Handle jika ada error dari validasi backend (Laravel)
       console.log(errors);
    }
  })
}
</script>

<template>
  <Head title="Tambah Data Pandu Genre" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 space-y-4">

      <div v-if="step === 1" class="w-full mt-4">
        <div class="bg-white shadow-md rounded-xl border border-gray-200 overflow-hidden w-full">
          <div class="bg-[#071556] text-white text-lg font-semibold px-4 py-2 text-center">
            Pencarian NIK Baduta
          </div>

          <div class="p-6">
            <label for="nikIbu" class="block mb-1 font-medium text-sm text-gray-700">NIK Baduta:</label>
            <input
              id="nikIbu"
              v-model="searchNIK"
              type="text"
              maxlength="16"
              placeholder="Masukkan NIK"
              class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition"
            />

            <div class="flex justify-end mt-4">
              <button
                @click="checkNIK"
                class="bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold px-5 py-2 rounded-lg shadow hover:shadow-lg hover:from-blue-700 hover:to-blue-800 transition duration-300 ease-in-out transform hover:-translate-y-0.5"
              >
                Cari
              </button>
            </div>

            <p v-if="error" class="text-red-600 mt-3 text-sm">{{ error }}</p>
          </div>
        </div>
      </div>

      <div v-if="showConfirmation" class="bg-yellow-100 border border-yellow-300 p-4 rounded-md shadow mt-4">
        <p class="text-sm text-gray-800">
          Baduta tidak teridentifikasi sebagai stunting. Apakah ingin tetap menambahkan?
        </p>
        <button
          @click="confirmNonStunting"
          class="mt-2 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition"
        >
          Ya, lanjutkan
        </button>
      </div>

      <div v-if="step === 2 && allowContinue" class="w-full bg-white rounded-xl shadow-md border border-gray-200">
        <div class="bg-[#071556] text-white text-lg font-semibold px-4 py-2 rounded-t-xl text-center">
          Form Terapi
        </div>

        <form @submit.prevent="submit" class="max-w-4xl mx-auto bg-white rounded-lg p-6 space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
              <div>
                <label class="block font-normal text-sm">Berat Badan (kg) <span class="text-red-500">*</span></label>
                <input 
                  v-model="form.berat_badan" 
                  type="number" 
                  step="0.01" 
                  class="w-full border border-orange-500 rounded px-3 py-1 text-sm font-normal focus:ring-2 focus:ring-orange-400 focus:outline-none" 
                  placeholder="Contoh: 10.5"
                />
              </div>

              <div>
                <label class="block font-normal text-sm">Lingkar Lengan (cm) <span class="text-red-500">*</span></label>
                <input 
                  v-model="form.lingkar_lengan" 
                  type="number" 
                  step="0.01" 
                  class="w-full border border-orange-500 rounded px-3 py-1 text-sm font-normal focus:ring-2 focus:ring-orange-400 focus:outline-none" 
                />
              </div>
            </div>

            <div class="space-y-4">
              <div>
                <label class="block font-normal text-sm">Panjang Badan (cm) <span class="text-red-500">*</span></label>
                <input 
                  v-model="form.panjang_badan" 
                  type="number" 
                  step="0.01" 
                  class="w-full border border-orange-500 rounded px-3 py-1 text-sm font-normal focus:ring-2 focus:ring-orange-400 focus:outline-none" 
                />
              </div>

              <div>
                <label class="block font-normal text-sm">Lingkar Kepala (cm) <span class="text-red-500">*</span></label>
                <input 
                  v-model="form.lingkar_kepala" 
                  type="number" 
                  step="0.01" 
                  class="w-full border border-orange-500 rounded px-3 py-1 text-sm font-normal focus:ring-2 focus:ring-orange-400 focus:outline-none" 
                />
              </div>
            </div>
          </div>

          <div class="flex flex-col items-end gap-2">
            <span v-if="validationError" class="text-red-600 text-sm font-medium">{{ validationError }}</span>
            
            <button 
              type="submit" 
              class="bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold px-5 py-2 rounded-lg shadow hover:shadow-lg hover:from-green-700 hover:to-green-800 transition duration-300 ease-in-out transform hover:-translate-y-0.5"
            >
              Simpan
            </button>
          </div>
        </form>
      </div>

    </div>
  </AppLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
</style>