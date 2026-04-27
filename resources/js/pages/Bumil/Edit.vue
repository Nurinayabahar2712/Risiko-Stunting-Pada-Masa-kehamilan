<script lang="ts" setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import { ref, onMounted, watch } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps<{ 
  bumil: {
    nama?: string;
    status_hamil?: string;
    usia_kehamilan?: string;
    latitude?: string;
    longitude?: string;
    penduduk_nik?: string;
    stunting?: string;
    TUF?: string;
    jumlah_anak_kandung?: string;
    tgl_lahir_ank_terakhir?: string;
    tinggi_badan?: string;
    berat_badan_sebelum_hamil?: string;
    berat_badan_saat_ini?: string;
    indeks_massa_tubuh?: string;
    kadar_hemoglobin?: string;
    LILA?: string;
    menggunakan_alat_kontrasepsi?: string;
    meerokok_terpapar?: string;
    sumber_air_minum?: string;
    fasilitas_BAB?: string;
    mendapatkan_tablet_tambah_darah?: string;
    meminum_table_tambah_darah?: string;
    penyuluhan_KIE?: string;
    fasilitas_layanan_rujukan?: string;
    fasilitas_bantuan_sosial?: string;
    riwayat_penyakit?: string;
    taksiran_berat_janin?: string;
    taksiran_berat_janin_diukur?: string;
    sudah_dapat_info_kontrasepsi?: string;
    metode_kontrasepsi_dipilih?: string[];
  };
}>();

const penyakitList = [
  'Hipertensi',
  'Diabetes',
  'Thyroid',
  'Penyakit Jantung',
  'TBC',
  'Asma',
  'Lainnya',
];

const sumberAirOptions = [
  "Air kemasan/Isi ulang", "Ledeng/PAM", "Sumur bor/Pompa", "Sumur terlindungi",
  "Sumur tak terlindungi", "Mata air terlindungi", "Mata air tak terlindungi",
  "Air permukaan (sungai/danau/waduk/kolam/irigasi)", "Air hujan", "Lainnya"
];

const fasilitasBABOptions = [
  "Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL",
  "Jamban pada MCK komunal dengan leher angsa dan tangki/septik/IPAL", "Lainnya", "Tidak ada"
];

// Inisialisasi form dengan props.bumil atau default kosong
const form = useForm({
  penduduk_nik: props.bumil.penduduk_nik ?? '',
  tgl_kunjungan: '', // kosong karena edit data tidak punya field ini (sesuai create)
  jumlah_anak_kandung: props.bumil.jumlah_anak_kandung ?? '',
  tgl_lahir_ank_terakhir: props.bumil.tgl_lahir_ank_terakhir ?? '',
  usia_kehamilan: props.bumil.usia_kehamilan ?? '0',
  TUF: props.bumil.TUF ?? '',
  tinggi_badan: props.bumil.tinggi_badan ?? '',
  berat_badan_sebelum_hamil: props.bumil.berat_badan_sebelum_hamil ?? '',
  berat_badan_saat_ini: props.bumil.berat_badan_saat_ini ?? '',
  indeks_massa_tubuh: props.bumil.indeks_massa_tubuh ?? '',
  riwayat_penyakit: props.bumil.riwayat_penyakit ?? '',
  kadar_hemoglobin: props.bumil.kadar_hemoglobin ?? '',
  LILA: props.bumil.LILA ?? '',
  taksiran_berat_janin: props.bumil.taksiran_berat_janin ?? '',
  taksiran_berat_janin_diukur: props.bumil.taksiran_berat_janin_diukur ?? '', // 'diukur' / 'tidak_diukur'
  menggunakan_alat_kontrasepsi: props.bumil.menggunakan_alat_kontrasepsi ?? '',
  sudah_dapat_info_kontrasepsi: props.bumil.sudah_dapat_info_kontrasepsi ?? '',
  metode_kontrasepsi_dipilih: props.bumil.metode_kontrasepsi_dipilih ?? [],
  sumber_air_minum: props.bumil.sumber_air_minum ?? '',
  fasilitas_BAB: props.bumil.fasilitas_BAB ?? '',
  meerokok_terpapar: props.bumil.meerokok_terpapar ?? '',
  longitude: props.bumil.longitude ?? '',
  latitude: props.bumil.latitude ?? '',
  mendapatkan_tablet_tambah_darah: props.bumil.mendapatkan_tablet_tambah_darah ?? '',
  meminum_table_tambah_darah: props.bumil.meminum_table_tambah_darah ?? '',
  penyuluhan_KIE: props.bumil.penyuluhan_KIE ?? '',
  fasilitas_layanan_rujukan: props.bumil.fasilitas_layanan_rujukan ?? '',
  fasilitas_bantuan_sosial: props.bumil.fasilitas_bantuan_sosial ?? '',
  stunting: props.bumil.stunting ?? '',
});

const adaPenyakit = ref(form.riwayat_penyakit.trim() !== '' ? 'Ada' : 'Tidak');

const selectedPenyakit = ref<string[]>([]);
const penyakitLainnya = ref('');

// Parsing riwayat_penyakit ke array dan isi penyakitLainnya
if (adaPenyakit.value === 'Ada' && form.riwayat_penyakit.trim() !== '') {
  const parts = form.riwayat_penyakit.split(',').map(p => p.trim());
  selectedPenyakit.value = parts.filter(p => !p.toLowerCase().startsWith('lainnya:'));
  const lainnya = parts.find(p => p.toLowerCase().startsWith('lainnya:'));
  if (lainnya) {
    penyakitLainnya.value = lainnya.split(':').slice(1).join(':').trim();
    selectedPenyakit.value.push('Lainnya');
  }
}

watch(adaPenyakit, val => {
  if (val === 'Tidak') {
    selectedPenyakit.value = [];
    penyakitLainnya.value = '';
  }
});

// Update riwayat_penyakit string sesuai pilihan
watch([selectedPenyakit, penyakitLainnya, adaPenyakit], () => {
  if (adaPenyakit.value === 'Ada') {
    form.riwayat_penyakit = selectedPenyakit.value
      .map(item => item === 'Lainnya' ? `Lainnya: ${penyakitLainnya.value}` : item)
      .join(', ');
  } else {
    form.riwayat_penyakit = '';
  }
});

// Hitung IMT otomatis saat berat badan saat ini dan tinggi badan berubah
watch(
  () => [form.berat_badan_saat_ini, form.tinggi_badan],
  ([berat, tinggi]) => {
    const beratNum = parseFloat(berat);
    const tinggiNum = parseFloat(tinggi);
    if (beratNum > 0 && tinggiNum > 0) {
      const tinggiMeter = tinggiNum / 100;
      const imt = beratNum / (tinggiMeter * tinggiMeter);
      form.indeks_massa_tubuh = imt.toFixed(2);
    } else {
      form.indeks_massa_tubuh = '';
    }
  }
);

onMounted(() => {
  if (navigator.geolocation && (!form.latitude || !form.longitude)) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        form.latitude = position.coords.latitude.toString();
        form.longitude = position.coords.longitude.toString();
      },
      (error) => {
        console.error('Gagal mengambil lokasi:', error);
      }
    );
  }
});

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Edit Data Bumil', href: `/bumil/${props.bumil.penduduk_nik}/edit` }
];

const errors = ref<string[]>([]);

const submitForm = () => {
  form.put(`/bumil/${props.bumil.penduduk_nik}`, {
    onSuccess: () => {
      window.location.href = '/penduduk';
    },
    onError: () => {
      errors.value = Object.values(form.errors).flat();
    }
  });
};
</script>

<template>
  <Head title="Edit Data Bumil" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 space-y-4">
      <div class="bg-[#071556] text-white text-lg font-semibold px-4 py-2 text-center rounded-t-lg">
        Form Data Bumil
      </div>

      <div v-if="errors.length" class="bg-red-100 text-red-700 p-4 rounded mb-6 border border-red-300 text-sm">
        <ul>
          <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
        </ul>
      </div>

      <form @submit.prevent="submitForm" class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 rounded-lg bg-white shadow-md text-sm">
        <input type="hidden" v-model="form.penduduk_nik" />

        <div>
          <label for="tgl_kunjungan" class="form-label font-normal text-sm">Tanggal Kunjungan</label>
          <!-- Karena di edit tidak ada tgl_kunjungan di data props, tetap kasih input kosong -->
          <input v-model="form.tgl_kunjungan" type="date" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="tgl_kunjungan" />
        </div>

        <div>
          <label for="jumlah_anak_kandung" class="form-label font-normal text-sm">Jumlah Anak Kandung</label>
          <input v-model="form.jumlah_anak_kandung" type="number" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="jumlah_anak_kandung" required />
        </div>

        <div>
          <label for="tgl_lahir_ank_terakhir" class="form-label font-normal text-sm">Tanggal Lahir Anak Terakhir</label>
          <input v-model="form.tgl_lahir_ank_terakhir" type="date" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="tgl_lahir_ank_terakhir" required />
        </div>

        <div>
          <label for="usia_kehamilan" class="form-label font-normal text-sm">Usia Kehamilan</label>
          <input v-model="form.usia_kehamilan" type="number" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="usia_kehamilan" required />
        </div>

        <div>
          <label for="TUF" class="form-label font-normal text-sm">TUF (cm)</label>
          <input v-model="form.TUF" type="number" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="TUF" placeholder="Hanya dapat diisi jika kehamilan ≥ 20 minggu" :disabled="!form.usia_kehamilan || Number(form.usia_kehamilan) < 20" />
        </div>

        <div>
          <label for="tinggi_badan" class="form-label font-normal text-sm">Tinggi Badan</label>
          <input v-model="form.tinggi_badan" type="number" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="tinggi_badan" required />
        </div>

        <div>
          <label for="berat_badan_sebelum_hamil" class="form-label font-normal text-sm">Berat Badan Sebelum Hamil</label>
          <input v-model="form.berat_badan_sebelum_hamil" type="text" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="berat_badan_sebelum_hamil" required />
        </div>

        <div>
          <label for="berat_badan_saat_ini" class="form-label font-normal text-sm">Berat Badan Saat Ini</label>
          <input v-model="form.berat_badan_saat_ini" type="text" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="berat_badan_saat_ini" required />
        </div>

        <div>
          <label for="indeks_massa_tubuh" class="form-label font-normal text-sm">Indeks Massa Tubuh</label>
          <input
            v-model="form.indeks_massa_tubuh"
            type="text"
            readonly
            class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm bg-gray-100"
            id="indeks_massa_tubuh"
          />
        </div>

        <div class="mb-4">
          <label class="font-medium block mb-1">Apakah Ibu Memiliki Riwayat Penyakit?</label>
          <label class="inline-flex items-center mr-4">
            <input type="radio" value="Ada" v-model="adaPenyakit" class="mr-2" />
            Ada
          </label>
          <label class="inline-flex items-center">
            <input type="radio" value="Tidak" v-model="adaPenyakit" class="mr-2" />
            Tidak
          </label>
        </div>

        <div v-if="adaPenyakit === 'Ada'" class="mb-4">
          <label class="font-medium block mb-1">Riwayat Penyakit</label>
          <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-sm">
            <label v-for="item in penyakitList" :key="item" class="flex items-center gap-2">
              <input
                type="checkbox"
                :value="item"
                v-model="selectedPenyakit"
              />
              {{ item }}
            </label>
          </div>

          <div v-if="selectedPenyakit.includes('Lainnya')" class="mt-2">
            <label class="text-sm block mb-1">Keterangan Lainnya</label>
            <input
              type="text"
              v-model="penyakitLainnya"
              placeholder="Contoh: Lupus"
              class="border rounded w-full p-2 text-sm"
            />
          </div>
        </div>

        <div>
          <label for="kadar_hemoglobin" class="form-label font-normal text-sm">Kadar Hemoglobin</label>
          <input v-model="form.kadar_hemoglobin" type="number" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="kadar_hemoglobin" required />
        </div>

        <div>
          <label for="LILA" class="form-label font-normal text-sm">LILA</label>
          <input v-model="form.LILA" type="number" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="LILA" required />
        </div>

        <div class="md:col-span-2">
          <label class="form-label font-normal text-sm">Taksiran Berat Janin (gram)</label>
          <div class="flex flex-col gap-2 mt-1">

            <label class="inline-flex items-center">
              <input type="radio" value="diukur" v-model="form.taksiran_berat_janin_diukur" class="mr-2" />
              Diukur
            </label>
            <label class="inline-flex items-center">
              <input type="radio" value="tidak_diukur" v-model="form.taksiran_berat_janin_diukur" class="mr-2" />
              Tidak Diukur
            </label>

            <div v-if="form.taksiran_berat_janin_diukur === 'diukur'" class="mt-2">
              <input
                v-model="form.taksiran_berat_janin"
                type="number"
                placeholder="Masukkan nilai TBJ dalam gram"
                class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm"
              />
            </div>
          </div>
        </div>

        <div>
          <label class="form-label font-normal text-sm">Terpapar Asap Rokok?</label>
          <select v-model="form.meerokok_terpapar" class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm">
            <option value="">Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label font-normal text-sm">Sumber Air Minum Utama:</label>
          <select v-model="form.sumber_air_minum" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm">
            <option value="" disabled>Pilih</option>
            <option v-for="option in sumberAirOptions" :key="option" :value="option">{{ option }}</option>
          </select>
        </div>

        <div>
          <label for="fasilitas_BAB" class="block text-sm font-medium text-gray-700">Fasilitas Buang Air Besar:</label>
          <select v-model="form.fasilitas_BAB" id="fasilitas_BAB" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm">
            <option value="" disabled>Pilih</option>
            <option v-for="option in fasilitasBABOptions" :key="option" :value="option">{{ option }}</option>
          </select>
        </div>

        <div>
          <label class="form-label font-normal text-sm">Apakah Sudah Memutuskan Menggunakan Alat Kontrasepsi Pasca Persalinan?</label>
          <select v-model="form.menggunakan_alat_kontrasepsi" class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm">
            <option value="">Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>

        <div class="md:col-span-2">
          <label class="form-label font-normal text-sm">Apakah ibu sudah mendapatkan informasi terkait metode kontrasepsi?</label>
          <div class="flex flex-col gap-2 mt-1">
            <label class="inline-flex items-center">
              <input type="radio" value="iya" v-model="form.sudah_dapat_info_kontrasepsi" class="mr-2" />
              Iya
            </label>
            <label class="inline-flex items-center">
              <input type="radio" value="tidak" v-model="form.sudah_dapat_info_kontrasepsi" class="mr-2" />
              Tidak
            </label>

            <div v-if="form.sudah_dapat_info_kontrasepsi === 'iya'" class="mt-2 grid grid-cols-2 gap-2">
              <label class="inline-flex items-center" v-for="opsi in ['Pil', 'Mal', 'Suntik', 'AKDR/IUD', 'Implan', 'Steril (MOW/MOP)']" :key="opsi">
                <input
                  type="checkbox"
                  :value="opsi"
                  v-model="form.metode_kontrasepsi_dipilih"
                  class="mr-2"
                />
                {{ opsi }}
              </label>
            </div>
          </div>
        </div>

        <div>
          <label for="penyuluhan_KIE" class="form-label font-normal text-sm">Penyuluhan KIE</label>
          <select
            v-model="form.penyuluhan_KIE"
            id="penyuluhan_KIE"
            class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm"
          >
            <option disabled value="">Pilih</option>
            <option value="Ya, perorang">Ya, perorang</option>
            <option value="Ya, kelompok">Ya, kelompok</option>
            <option value="Tidak">Tidak</option>
          </select>        
        </div>

        <div>
          <label class="form-label font-normal text-sm">Mendapatkan Tablet Tambah Darah?</label>
          <select v-model="form.mendapatkan_tablet_tambah_darah" class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm">
            <option value="">Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>

        <div>
          <label class="form-label font-normal text-sm">Meminum Tablet Tambah Darah?</label>
          <select v-model="form.meminum_table_tambah_darah" class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm">
            <option value="">Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>

        <div>
          <label for="fasilitas_layanan_rujukan" class="form-label font-normal text-sm">Fasilitas Layanan Rujukan</label>
          <select v-model="form.fasilitas_layanan_rujukan" class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm">
            <option disabled value="">Pilih</option>
            <option value="Ya">Ya, Sedang di Proses</option>
            <option value="Ya">Ya, Sudah Mendapat Bantuan Sosial</option>
            <option value="Tidak">Tidak</option>
          </select>        
        </div>

        <div>
          <label for="fasilitas_bantuan_sosial" class="form-label font-normal text-sm">Fasilitas Bantuan Sosial</label>
          <select
            v-model="form.fasilitas_bantuan_sosial"
            id="fasilitas_bantuan_sosial"
            class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm"
          >
            <option disabled value="">Pilih</option>
            <option value="Ya, sedang di proses">Ya, sedang di proses</option>
            <option value="Ya, sudah mendapat bantuan sosial">Ya, sudah mendapat</option>
            <option value="Tidak, karena tidak memenuhi syarat">Tidak, tidak memenuhi syarat</option>
            <option value="Tidak, karena sudah menerima bantuan">Tidak, sudah menerima</option>
          </select>        
        </div>


        <div class="col-span-1 md:col-span-2 flex justify-end">
          <button type="submit" class="bg-green-500 text-white px-6 py-1 rounded hover:bg-green-600 transition text-sm">
            Perbarui Data
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<style scoped>
/* Jika ingin menambahkan style sama dengan create.vue, tambahkan di sini */
</style>
