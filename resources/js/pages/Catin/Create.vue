<script lang="ts" setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, onMounted, watch } from 'vue';
import { BreadcrumbItem } from '@/types';
import Modal from '@/components/Modal.vue';
import axios from 'axios';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/solid';

const penduduk_nik = ref<string>(new URLSearchParams(window.location.search).get('nik') || '');
const namaCatin = ref<string>('');

// Breadcrumbs
const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Tambah Data Catin', href: '/catin/create' },
];

// Opsi dropdown
const sumberAirOptions = [
  "Air kemasan/Isi ulang", "Ledeng/PAM", "Sumur bor/Pompa", "Sumur terlindungi",
  "Sumur tak terlindungi", "Mata air terlindungi", "Mata air tak terlindungi",
  "Air permukaan (sungai/danau/waduk/kolam/irigasi)", "Air hujan", "Lainnya"
];

type Kecamatan = 'Ujung' | 'Bacukiki' | 'Bacukiki Barat' | 'Soreang';

const fasilitasBABOptions = [
  "Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL",
  "Jamban pada MCK komunal dengan leher angsa dan tangki/septik/IPAL", "Lainnya", "Tidak ada"
];

const kelurahanMap: Record<Kecamatan, string[]> = {
  Ujung: ['Labukkang', 'Lapadde', 'Mallusetasi', 'Ujung Bulu', 'Ujung Sabbang'],
  Bacukiki: ['Galung Maloang', 'Lemoe', 'Lompoe', 'Watang bacukiki'],
  'Bacukiki Barat' : ['Bumi Harapan', 'Cappa galung', 'Kampung Baru', 'Lumpue', 'Sumpang Minangae', 'Tiro Sompe'],
  Soreang: ['Bukit Harapan', 'Bukit Indah', 'Kampung Pisang', 'Lakessi', 'Ujung Baru', 'Ujung Lare', 'attang Soreang']
};

const kelurahanOptions = ref<string[]>([]);

// Form state untuk Catin
const form = useForm({
  nik_catin1: penduduk_nik.value,
  nik_catin2: '',
  nama: '',
  // tanggal_kunjungan: '',        // <--- tambahkan ini
  tanggal_pernikahan: '',
  tanggal_pemeriksaan:'',
  tempat_pemeriksaan: '',
  tinggi_badan: 0,
  berat_badan: 0,
  indeks_massa_tubuh: '',
  pemeriksaan_hb: '',
  kadar_hemoglobin: 0,
  LILA: 0,
  catin_wanita_merokok_terpapar: '',
  catin_pria_merokok_terpapar: '',
  sumber_air_minum: '',
  fasilitas_BAB: '',
  longitude: '',
  latitude: '',
  mendapatkan_tablet_tambah_darah: '',
  meminum_tablet_tambah_darah: '',
  suplemen_makanan:'',
  penyuluhan_KIE: '',
  fasilitas_layanan_rujukan: '',
  fasilitas_bantuan_sosial: '',
  penduduk_nik: penduduk_nik.value,
});

// Form state untuk Pasangan Baru
const formPasangan = useForm({
  nik: '',
  nama: '',
  tanggal_lahir: '',
  agama: '',
  jenis_kelamin: '',
  kecamatan: '' as Kecamatan | '',
  kelurahan: '',
  RT: '',
  RW: '',
  alamat: '',
  no_hp: '',
  kategori: 'catin'
});

const errors = ref<string[]>([]);
const showModal = ref(false);
const namaPasangan = ref<string>('');

// Step Control
const step = ref(1);
const isSubmitting = ref(false);
const noHpWithoutCode = ref<string>('');

// Fetch catin data when component mounts
onMounted(async () => {
  if (penduduk_nik.value) {
    try {
      const response = await axios.post('/cek-nik', {
        nik: penduduk_nik.value
      });
      if (response.data.status === 'data ada') {
        namaCatin.value = response.data.nama;
        form.nama = response.data.nama;
      }
    } catch (error) {
      console.error('Error fetching catin data:', error);
    }
  }

  // Ambil lokasi GPS
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      position => {
        form.latitude = position.coords.latitude.toString();
        form.longitude = position.coords.longitude.toString();
      },
      error => {
        console.warn('Gagal mendapatkan lokasi:', error.message);
      }
    );
  }
});


watch(
  () => [form.berat_badan, form.tinggi_badan],
  ([berat, tinggi]) => {
    const beratNum = Number(berat);
    const tinggiNum = Number(tinggi);
    if (!isNaN(beratNum) && !isNaN(tinggiNum) && beratNum > 0 && tinggiNum > 0) {
      const tinggiMeter = tinggiNum / 100;
      const imt = beratNum / (tinggiMeter * tinggiMeter);
      form.indeks_massa_tubuh = imt.toFixed(2);
    } else {
      form.indeks_massa_tubuh = '';
    }
  }
);


const onKecamatanChange = () => {
  const selected = formPasangan.kecamatan;
  kelurahanOptions.value = selected && kelurahanMap[selected as Kecamatan]
    ? kelurahanMap[selected as Kecamatan]
    : [];
};

// Cek data pasangan
const checkPasangan = async () => {
  try {
    const response = await axios.post('/cek-nik', {
      nik: form.nik_catin2
    });
    if (response.data.status === 'data ada') {
      namaPasangan.value = response.data.nama;
    } else {
      namaPasangan.value = '';
      alert("Data pasangan tidak ditemukan. Anda dapat menambah data pasangan baru.");
      showModal.value = true;
    }
  } catch (error: unknown) {
    namaPasangan.value = '';
    if (error instanceof Error) {
      alert("Terjadi kesalahan: " + error.message);
    } else {
      alert("Terjadi kesalahan tidak diketahui");
    }
  }
};

// Submit data pasangan baru
const submitPasangan = async () => {
  if (isSubmitting.value) return;
  isSubmitting.value = true;

  try {
    await formPasangan.post('/catin/storePasanganBaru', {
      preserveScroll: true,
      preserveState: true,
      onSuccess: () => {
        form.nik_catin2 = formPasangan.nik;
        namaPasangan.value = formPasangan.nama;
        showModal.value = false;
        formPasangan.reset();
      },
      onError: (errors) => {
        console.error('Error saving partner data:', errors);
        alert("Kesalahan saat menyimpan data pasangan: " + JSON.stringify(errors));
      }
    });
  } catch (error) {
    console.error('Error saving partner data:', error);
    alert("Terjadi kesalahan: " + (error.response?.data?.message || "Kesalahan tidak diketahui"));
  } finally {
    isSubmitting.value = false;
  }
};

// Submit Form Catin
const submitForm = () => {
  if (isSubmitting.value) return;
  isSubmitting.value = true;

  form.post('/catin', {
    onSuccess: (response) => {
      console.log('Data berhasil disimpan:', response);
      window.location.href = '/penduduk';
    },
    onError: () => {
      errors.value = Object.values(form.errors).flat();
      console.error('Kesalahan saat menyimpan data:', errors.value);
      isSubmitting.value = false;
    }
  });
};

const nextStep = () => {
  step.value++;
};

const prevStep = () => {
  step.value--;
};

const goToFormPendudukBaru = () => {
  showModal.value = true;
};

// Update form.no_hp setiap kali user mengetik
watch(noHpWithoutCode, (val) => {
  formPasangan.no_hp = val ? `+62${val}` : '';
});

const handlePemeriksaanHBChange = () => {
  if (form.pemeriksaan_hb !== 'Ya') {
    form.kadar_hemoglobin = 0;
  }
};
</script>

<template>
  <Head title="Tambah Data Catin" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 space-y-2">
          <div class="bg-[#071556] text-white text-lg font-semibold px-4 py-2 text-center rounded-t-lg">
      Form Calon Pengantin
    </div>
      <div class="bg-white shadow rounded p-4 relative">
        <div v-if="errors.length" class="alert alert-danger">
          <ul>
            <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
          </ul>
        </div>

        <form @submit.prevent="submitForm">
          <!-- Step 1: Data Catin -->
          <div v-if="step === 1">
            <div class="mb-3">
              <label class="form-label text-sm font-normal">NIK Catin:</label>
              <input
                type="text"
                v-model="form.nik_catin1"
                class="form-control py-1 border border-orange-300 rounded-sm text-sm font-normal px-2"
                disabled
              />
            </div>
            <div class="mb-3">
              <label class="form-label text-sm font-normal">Nama Catin:</label>
              <input
                type="text"
                v-model="form.nama"
                class="form-control py-1 border border-orange-300 rounded-sm text-sm font-normal px-2"
                disabled
              />
            </div>
            <div class="mb-3">
              <label class="form-label text-sm font-normal">NIK Pasangan:</label>
              <input
                v-model="form.nik_catin2"
                type="text"
                class="form-control py-1 border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition"
                placeholder="Masukkan NIK Pasangan"
                maxlength="16"
              />
              <div class="flex gap-3 mt-2">
                <button
                  type="button"
                  @click="checkPasangan"
                  class="flex items-center gap-2 px-4 py-1 bg-orange-500 text-white rounded text-sm font-normal transition duration-300 ease-in-out transform hover:-translate-y-0.5"
                >
                  <MagnifyingGlassIcon class="w-4 h-4" />
                  Cek Data Pasangan
                </button>
                <button
                  type="button"
                  @click="goToFormPendudukBaru"
                  class="flex items-center gap-2 px-4 py-1 bg-green-600 text-white rounded text-sm font-normal transition duration-300 ease-in-out transform hover:-translate-y-0.5"
                >
                  <PlusIcon class="w-4 h-4" />
                  Tambah Pasangan Baru
                </button>
              </div>
            </div>
            <div v-if="namaPasangan" class="mt-2 text-sm font-normal">
              <strong>Nama Pasangan:</strong> {{ namaPasangan }}
            </div>
<div class="flex justify-end mt-4">
  <button
    class="bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-normal px-4 py-2 rounded shadow hover:shadow-lg hover:from-blue-700 hover:to-blue-800 transition duration-300 ease-in-out transform hover:-translate-y-0.5"
    @click="nextStep"
    :disabled="!namaPasangan || isSubmitting"
  >
    Berikutnya
  </button>
</div>

          </div>

<!-- Step 2: Form Data Kesehatan Catin -->
<div v-if="step === 2">
  <!-- Header -->

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-medium text-black">Tanggal Pernikahan:</label>
      <input v-model="form.tanggal_pernikahan" type="date" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
    </div>
    <div>
      <label class="block text-sm font-medium text-black">Tanggal Pemeriksaan:</label>
      <input v-model="form.tanggal_pemeriksaan" type="date" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
    </div>

    <div>
      <label class="block text-sm font-medium text-black">Tempat Pemeriksaan:</label>
      <select v-model="form.tempat_pemeriksaan" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
        <option value="" disabled>Pilih tempat pemeriksaan</option>
        <option value="Puskesmas">Puskesmas</option>
        <option value="Rumah Sakit">Rumah Sakit</option>
        <option value="Bidan">Bidan</option>
        <option value="Lainnya">Lainnya</option>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium text-black">Tinggi Badan CATIN Wanita:</label>
      <input v-model="form.tinggi_badan" type="number" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
    </div>

    <div>
      <label class="block text-sm font-medium text-black">Berat Badan CATIN Wanita:</label>
      <input v-model="form.berat_badan" type="number" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
    </div>

    <div>
      <label class="block text-sm font-medium text-black">Indeks Massa Tubuh (IMT):</label>
      <input v-model="form.indeks_massa_tubuh" type="number" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
    </div>

    <div>
      <label class="block text-sm font-medium text-black">Apakah pemeriksaan hemoglobin (HB)?</label>
      <select v-model="form.pemeriksaan_hb" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
        <option value="" disabled>-- Pilih --</option>
        <option value="Ya">Ya</option>
        <option value="Tidak">Tidak</option>
      </select>
    </div>

    <div v-if="form.pemeriksaan_hb === 'Ya'">
      <label class="block text-sm font-medium text-black">Kadar Hemoglobin:</label>
      <input v-model.number="form.kadar_hemoglobin" type="number" step="0.1" min="0" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
    </div>

    <div>
      <label class="block text-sm font-medium text-black">Lingkar Lengan Atas (LILA):</label>
      <input v-model="form.LILA" type="number" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
    </div>

    <div>
      <label class="block text-sm font-medium text-black">CATIN Wanita merokok/terpapar?</label>
      <select v-model="form.catin_wanita_merokok_terpapar" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
        <option value="Ya">Ya</option>
        <option value="Tidak">Tidak</option>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium text-black">CATIN Pria merokok/terpapar?</label>
      <select v-model="form.catin_pria_merokok_terpapar" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
        <option value="Ya">Ya</option>
        <option value="Tidak">Tidak</option>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium text-black">Sumber Air Minum Utama:</label>
      <select v-model="form.sumber_air_minum" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
        <option value="" disabled>Pilih</option>
        <option v-for="option in sumberAirOptions" :key="option" :value="option">{{ option }}</option>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium text-black">Fasilitas Buang Air Besar:</label>
      <select v-model="form.fasilitas_BAB" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
        <option value="" disabled>Pilih</option>
        <option v-for="option in fasilitasBABOptions" :key="option" :value="option">{{ option }}</option>
      </select>
    </div>
  </div>

  <!-- Tombol Navigasi -->
  <div class="flex justify-between mt-6">
    <button type="button" @click="prevStep" class="px-6 py-1 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 w-32">Kembali</button>
    <button type="button" @click="nextStep" class="px-6 py-1 text-sm font-medium text-white bg-[#37347E] rounded-lg w-32" :disabled="isSubmitting">Selanjutnya</button>
  </div>
</div>



          <!-- Step 3: Data Pendampingan Bulanan -->
          <div v-if="step === 3">
            <h3>Data Pendampingan :</h3>
            <div class="mb-3">
              <!-- <label class="form-label">Longitude:</label>
              <input v-model="form.longitude" type="text" class="form-control" readonly />
            </div>
            <div class="mb-3">
              <label class="form-label">Latitude:</label>
              <input v-model="form.latitude" type="text" class="form-control" readonly />
            </div> -->
            <div class="mb-3">
              <label class="form-label">Pemberian Penyuluhan/KIE oleh Pendamping Keluarga?</label>
              <select v-model="form.penyuluhan_KIE" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                <option value="Ya">Ya, Perorangan</option>
                <option value="Ya">Ya, Kelompok</option>
                <option value="Tidak">Tidak</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Apakah Catin Wanita Mendapatkan Tablet Tambah Darah?</label>
              <select v-model="form.mendapatkan_tablet_tambah_darah" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                <option value="Ya">Ya</option>
                <option value="Tidak">Tidak</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Apakah Catin Wanita Meminum Tablet Tambah Darah?</label>
              <select v-model="form.meminum_tablet_tambah_darah" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                <option value="Ya">Ya</option>
                <option value="Tidak">Tidak</option>
              </select>
            </div>
              <div class="mb-3">
              <label class="form-label">Apakah Catin Sudah Mendaptkan Suplemen Makanan?</label>
              <select v-model="form.suplemen_makanan" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                <option value="Ya">Ya</option>
                <option value="Tidak">Tidak</option>
              </select>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Pemberian Fasilitas Pelayanan Rujukan?</label>
              <select v-model="form.fasilitas_layanan_rujukan" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                <option value="Ya">Ya, Sedang di Proses</option>
                <option value="Ya">Ya, Sudah Mendapat Bantuan Sosial</option>
                <option value="Tidak">Tidak</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Pemberian Fasilitas Bantuan Sosial oleh Tim Pendamping Keluarga (jika memenuhi syarat)?</label>
              <select v-model="form.fasilitas_bantuan_sosial" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                <option value="Ya">Ya, Sedang di Proses</option>
                <option value="Ya">Ya, Sudah Mendapat Bantuan Sosial</option>
                <option value="Tidak">Tidak, Karena Tidak Memenuhi Syarat</option>
                <option value="Tidak">Tidak, Karena Sudah Menerima Bantuan</option>
              </select>
            </div>
            <div class="flex justify-between mt-4">
              <button type="button" @click="prevStep" class="bg-gradient-to-r from-orange-400 to-orange-400 text-white text-sm font-normal px-4 py-2 rounded shadow hover:shadow-lg hover:from-orange-400 hover:to-orange-500 transition duration-300 ease-in-out transform hover:-translate-y-0.5">Kembali</button>
              <button type="submit" class="bg-gradient-to-r from-green-500 to-green-500 text-white font-semibold px-5 py-2 rounded-lg shadow hover:shadow-lg hover:from-green-500 hover:to-green-600 transition duration-300 ease-in-out transform hover:-translate-y-0.5" :disabled="isSubmitting">Simpan Data</button>
            </div>
          </div>
          </div>

          
          <!-- Modal Untuk Input Data Pasangan -->
<Modal v-model:show="showModal">
  <div class="mt-4 mb-4 px-4 sm:px-6">
    <!-- Container scrollable di mobile, hilang di desktop -->
    <div class="max-h-[80vh] overflow-y-auto md:overflow-y-visible pr-2">
      <form @submit.prevent="submitPasangan" class="space-y-4">
        <!-- Grid 1 kolom mobile, 2 kolom sm ke atas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="form-label text-sm font-normal">NIK Pasangan:</label>
            <input
              v-model="formPasangan.nik"
              type="text"
              maxlength="16"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>

          <div>
            <label class="form-label text-sm font-normal">Nama Pasangan:</label>
            <input
              v-model="formPasangan.nama"
              type="text"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>

          <div>
            <label class="form-label text-sm font-normal">Tanggal Lahir:</label>
            <input
              v-model="formPasangan.tanggal_lahir"
              type="date"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>

          <div>
            <label class="block font-normal text-sm">Agama:</label>
            <select
              v-model="formPasangan.agama"
              required
              class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400"
            >
              <option value="">-- Pilih Agama --</option>
              <option value="Islam">Islam</option>
              <option value="Kristen">Kristen</option>
              <option value="Katolik">Katolik</option>
              <option value="Hindu">Hindu</option>
              <option value="Buddha">Buddha</option>
              <option value="Konghucu">Konghucu</option>
              <option value="Kepercayaan Lainnya">Kepercayaan Lainnya</option>
            </select>
          </div>

          <div>
            <label class="form-label text-sm font-normal">Jenis Kelamin:</label>
            <select
              v-model="formPasangan.jenis_kelamin"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            >
              <option value="">-- Pilih --</option>
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>

          <div>
            <label class="form-label text-sm font-normal">Kecamatan:</label>
            <select
              v-model="formPasangan.kecamatan"
              @change="onKecamatanChange"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            >
              <option value="">-- Pilih --</option>
              <option value="Ujung">Ujung</option>
              <option value="Bacukiki">Bacukiki</option>
              <option value="Bacukiki Barat">Bacukiki Barat</option>
              <option value="Soreang">Soreang</option>
            </select>
          </div>

          <div>
            <label class="form-label text-sm font-normal">Kelurahan:</label>
            <select
              v-model="formPasangan.kelurahan"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            >
              <option value="">-- Pilih Kelurahan --</option>
              <option
                v-for="kelurahan in kelurahanOptions"
                :key="kelurahan"
                :value="kelurahan"
              >
                {{ kelurahan }}
              </option>
            </select>
          </div>

          <div>
            <label class="form-label text-sm font-normal">RT:</label>
            <input
              v-model="formPasangan.RT"
              type="text"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>

          <div>
            <label class="form-label text-sm font-normal">RW:</label>
            <input
              v-model="formPasangan.RW"
              type="text"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>
        </div>

        <div>
          <label class="form-label text-sm font-normal">Alamat:</label>
          <textarea
            v-model="formPasangan.alamat"
            rows="3"
            required
            class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
          ></textarea>
        </div>

        <div>
          <label class="block font-normal text-sm">No Telepon:</label>
          <div class="flex items-center border border-orange-500 rounded">
            <span
              class="px-2 text-sm text-gray-700 bg-gray-100 border-r border-orange-500"
              >+62</span
            >
            <input
              v-model="noHpWithoutCode"
              type="text"
              placeholder="81234567890"
              required
              class="w-full px-3 py-1 text-sm font-normal rounded-r focus:outline-none focus:ring-2 focus:ring-orange-400"
            />
          </div>
          <p
            v-if="noHpWithoutCode && !noHpWithoutCode.match(/^\d{9,12}$/)"
            class="text-red-600 text-xs mt-1"
          >
            Nomor harus 9–12 digit tanpa kode negara.
          </p>
        </div>

<div class="flex justify-end mt-4 gap-3">
            <button type="button" @click="showModal = false" class="flex items-center justify-center gap-2 w-full bg-red-600 hover:bg-red-700 text-white text-sm font-normal rounded-lg shadow-md h-8">Batal</button>
            <button type="submit" class="flex items-center justify-center gap-2 w-full bg-[#071556] text-white text-sm font-normal rounded-lg shadow-md h-8">Simpan</button>
          </div>
      </form>
    </div>
  </div>
</Modal>



        </form>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped>
input, select, textarea {
  display: block;
  margin-bottom: 10px;
  width: 100%;
}
label {
  font-weight: normal;
}
button {
  margin-top: 15px;
}
.alert {
  color: #d9534f;

}
</style>