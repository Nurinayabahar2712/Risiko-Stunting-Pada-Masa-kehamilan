<script setup lang="ts">
import { computed, ref, watch, onMounted } from 'vue';
import { router, Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

const props = defineProps<{
  penduduk_nik: string;
  nama: string;
  // Objek kunjungan_terakhir bisa null jika ini kunjungan pertama
  kunjungan_terakhir?: {
    tanggal_kunjungan: string;
    usia_kehamilan: number;
    tinggi_badan?: number;
  } | null;
  
  // Data Induk Bumil
  data_bumil?: {
    created_at: string; 
    updated_at: string; 
    tgl_kunjungan?: string; 
    usia_kehamilan: number;
    tinggi_badan?: number;
    berat_badan_sebelum_hamil?: number;
  } | null;
}>();

// --- DEFINISI BREADCRUMBS ---
const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Bumil', href: '/bumil' },
  { title: 'Detail Bumil', href: `/bumil/${props.penduduk_nik}` },
  { title: 'Tambah Kunjungan', href: '#' },
];

const sumberAirOptions = [
  "Air kemasan/Isi ulang", "Ledeng/PAM", "Sumur bor/Pompa", "Sumur terlindungi",
  "Sumur tak terlindungi", "Mata air terlindungi", "Mata air tak terlindungi",
  "Air permukaan (sungai/danau/waduk/kolam/irigasi)", "Air hujan", "Lainnya"
];

const fasilitasBABOptions = [
  "jamban milik sendiri dengan leher angsa tangki septik/IPAL dan dilakukan penyedotan secara berkala",
  "Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL",
  "Jamban pada MCK komunai dengan leher angsa dan tangki septik/IPAL",
  "Tidak ada"
];

const kunjunganForm = ref({
  tanggal: '',
  tgl_kunjungan: '', 
  usia_kehamilan: '',
  TUF: '',
  tinggi_badan: '',
  berat_badan_sebelum_hamil: '',
  berat_badan_saat_ini: '',
  indeks_massa_tubuh: '',
  kadar_hemoglobin: '',
  LILA: '',
  sumber_air_minum: '',
  fasilitas_BAB: '',
  meerokok_terpapar: '',
  mendapatkan_tablet_tambah_darah: '',
  meminum_table_tambah_darah: '',
});

onMounted(() => {
  if (props.data_bumil) {
    // Isi Tinggi Badan dari data induk
    if (props.data_bumil.tinggi_badan) {
      kunjunganForm.value.tinggi_badan = props.data_bumil.tinggi_badan.toString();
    }
    
    // Isi Berat Badan Sebelum Hamil dari data induk
    if (props.data_bumil.berat_badan_sebelum_hamil) {
      kunjunganForm.value.berat_badan_sebelum_hamil = props.data_bumil.berat_badan_sebelum_hamil.toString();
    }
  }
  
  // Opsional: Jika tinggi badan pernah berubah di kunjungan terakhir, ambil yang terbaru
  if (props.kunjungan_terakhir?.tinggi_badan) {
    kunjunganForm.value.tinggi_badan = props.kunjungan_terakhir.tinggi_badan.toString();
  }
});

// LOGIKA OTOMATISASI USIA KEHAMILAN
watch(() => kunjunganForm.value.tanggal, (tanggalBaru) => {
  if (!tanggalBaru) return; 

  let tglLama = null;
  let usiaLama = 0;

  // SKENARIO 1: SUDAH PERNAH KUNJUNGAN
  if (props.kunjungan_terakhir) {
    tglLama = new Date(props.kunjungan_terakhir.tanggal_kunjungan);
    usiaLama = parseInt(props.kunjungan_terakhir.usia_kehamilan.toString());
  } 
  // SKENARIO 2: KUNJUNGAN PERTAMA
  else if (props.data_bumil) {
    const tanggalPatokan = props.data_bumil.tgl_kunjungan || props.data_bumil.created_at;
    tglLama = new Date(tanggalPatokan);
    usiaLama = parseInt(props.data_bumil.usia_kehamilan.toString());
  }

  if (tglLama) {
    const tglBaruObj = new Date(tanggalBaru);
    const selisihWaktu = tglBaruObj.getTime() - tglLama.getTime();
    const selisihHari = selisihWaktu / (1000 * 3600 * 24);

    if (selisihHari > 0) {
      const tambahMinggu = Math.floor(selisihHari / 7);
      const hasilOtomatis = usiaLama + tambahMinggu;
      kunjunganForm.value.usia_kehamilan = hasilOtomatis.toString();
    }
  }
});

// Hitung otomatis IMT
const imt = computed(() => {
  const berat = parseFloat(kunjunganForm.value.berat_badan_saat_ini);
  const tinggi = parseFloat(kunjunganForm.value.tinggi_badan);
  if (!isNaN(berat) && !isNaN(tinggi) && tinggi > 0) {
    const tinggiMeter = tinggi / 100;
    return (berat / (tinggiMeter * tinggiMeter)).toFixed(2);
  }
  return '';
});

watch(imt, (val) => {
  kunjunganForm.value.indeks_massa_tubuh = val;
});

function submitKunjungan() {
  router.post('/kunjunganbumil', {
    penduduk_nik: props.penduduk_nik,
    ...kunjunganForm.value,
  }, {
    onSuccess: () => {
      router.visit(`/bumil/${props.penduduk_nik}`);
    },
    onError: (errors) => {
      console.error('Error submitting form:', errors);
    }
  });
}

function cancelKunjungan() {
  router.visit(`/bumil/${props.penduduk_nik}`);
}
</script>

<template>
  <Head title="Tambah Kunjungan" />

  <AppLayout :breadcrumbs="breadcrumbs">
    
    <div class="p-6 mt-6 bg-white shadow-md rounded-md mx-4 sm:mx-6 text-sm mb-6">
      
      <div class="text-sm">
        <h3 class="font-semibold text-center text-lg mb-4 mt-0 text-blue-900">Form Kunjungan Ibu Hamil</h3>
        
        <div class="mb-6 p-4 bg-blue-50 rounded border border-blue-100">
          <p><strong>NIK:</strong> {{ props.penduduk_nik }}</p>
          <p><strong>Nama Ibu:</strong> {{ props.nama }}</p>
        </div>

        <div v-if="props.kunjungan_terakhir" class="mb-4 text-xs text-gray-600 border-l-4 border-blue-400 pl-2 bg-gray-50 p-2">
            <span class="font-semibold text-blue-600">Info Kunjungan Terakhir:</span> <br>
            Tanggal: {{ props.kunjungan_terakhir.tanggal_kunjungan }} <br>
            Usia Kehamilan: {{ props.kunjungan_terakhir.usia_kehamilan }} minggu
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block mb-1 font-medium">Tanggal Kunjungan</label>
            <input type="date" v-model="kunjunganForm.tanggal" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500" />
          </div>
          <div>
            <label class="block mb-1 font-medium">Usia Kehamilan (minggu)</label>
            <input type="number" v-model="kunjunganForm.usia_kehamilan" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500 bg-gray-100" readonly />
            <small class="text-gray-500 text-xs">*Terisi otomatis berdasarkan tanggal</small>
          </div>
          <div>
            <label class="block mb-1 font-medium">Taksiran Usia Fetus (TUF)</label>
            <input type="text" v-model="kunjunganForm.TUF" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500" />
          </div>
          <div>
            <label class="block mb-1 font-medium">Tinggi Badan (cm)</label>
            <input type="number" v-model="kunjunganForm.tinggi_badan" step="0.1" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500" />
          </div>
          <div>
            <label class="block mb-1 font-medium">Berat Badan Sebelum Hamil (kg)</label>
            <input type="number" v-model="kunjunganForm.berat_badan_sebelum_hamil" step="0.1" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500" required />
          </div>
          <div>
            <label class="block mb-1 font-medium">Berat Badan Saat Ini (kg)</label>
            <input type="number" v-model="kunjunganForm.berat_badan_saat_ini" step="0.1" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500" required />
          </div>
          <div>
            <label class="block mb-1 font-medium">IMT</label>
            <input type="number" v-model="kunjunganForm.indeks_massa_tubuh" step="0.1" class="w-full border-gray-300 border px-3 py-2 rounded bg-gray-100" readonly />
          </div>
          <div>
            <label class="block mb-1 font-medium">Kadar Hemoglobin (g/dL)</label>
            <input type="number" v-model="kunjunganForm.kadar_hemoglobin" step="0.1" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500" />
          </div>
          <div>
            <label class="block mb-1 font-medium">LILA (cm)</label>
            <input type="number" v-model="kunjunganForm.LILA" step="0.1" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500" />
          </div>
          <div>
            <label class="block mb-1 font-medium">Sumber Air Minum</label>
            <select v-model="kunjunganForm.sumber_air_minum" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500">
              <option disabled value="">Pilih</option>
              <option v-for="opt in sumberAirOptions" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          <div>
            <label class="block mb-1 font-medium">Fasilitas BAB</label>
            <select v-model="kunjunganForm.fasilitas_BAB" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500">
              <option disabled value="">Pilih</option>
              <option v-for="opt in fasilitasBABOptions" :key="opt" :value="opt">{{ opt }}</option>
            </select>
          </div>
          <div>
            <label class="block mb-1 font-medium">Terpapar Asap Rokok</label>
            <select v-model="kunjunganForm.meerokok_terpapar" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500">
              <option disabled value="">Pilih</option>
              <option value="Ya">Ya</option>
              <option value="Tidak">Tidak</option>
            </select>
          </div>
          <div>
            <label class="block mb-1 font-medium">Mendapatkan Tablet Tambah Darah</label>
            <select v-model="kunjunganForm.mendapatkan_tablet_tambah_darah" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500">
              <option disabled value="">Pilih</option>
              <option value="Ya">Ya</option>
              <option value="Tidak">Tidak</option>
            </select>
          </div>
          <div>
            <label class="block mb-1 font-medium">Meminum Tablet Tambah Darah</label>
            <select v-model="kunjunganForm.meminum_table_tambah_darah" class="w-full border-gray-300 border px-3 py-2 rounded focus:ring-blue-500 focus:border-blue-500">
              <option disabled value="">Pilih</option>
              <option value="Ya">Ya</option>
              <option value="Tidak">Tidak</option>
            </select>
          </div>
        </div>

        <div class="mt-6 flex justify-end space-x-2 border-t pt-4">
          <button @click="cancelKunjungan" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">
            Batal
          </button>
          <button @click="submitKunjungan" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded transition shadow-md">
            Simpan Kunjungan
          </button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped>
input:focus, select:focus {
  outline: none;
}
</style>