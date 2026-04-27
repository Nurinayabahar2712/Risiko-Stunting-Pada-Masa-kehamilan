<script lang="ts" setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, onMounted, watch } from 'vue';
import { BreadcrumbItem } from '@/types';

const props = defineProps<{ 
  catin: {
    nik_catin1?: string;
    nik_catin2?: string;
    tanggal_kunjungan?: string;
    tanggal_pernikahan?: string;
    tanggal_pemeriksaan?: string;
    tempat_pemeriksaan?: string;
    tinggi_badan?: string;
    berat_badan?: string;
    indeks_massa_tubuh?: string;
    pemeriksaan_hb?: string;
    kadar_hemoglobin?: string;
    LILA?: string;
    catin_wanita_merokok_terpapar?: string;
    catin_pria_merokok_terpapar?: string;
    sumber_air_minum?: string;
    fasilitas_BAB?: string;
    mendapatkan_tablet_tambah_darah?: string;
    meminum_table_tambah_darah?: string;
    suplemen_makanan?: string;
    penyuluhan_KIE?: string;
    fasilitas_layanan_rujukan?: string;
    fasilitas_bantuan_sosial?: string;
    latitude?: string;
    longitude?: string;
  };
}>();

const form = useForm({
  nik_catin1: props.catin.nik_catin1 ?? '',
  nik_catin2: props.catin.nik_catin2 ?? '',
  tanggal_kunjungan: props.catin.tanggal_kunjungan ?? '',
  tanggal_pernikahan: props.catin.tanggal_pernikahan ?? '',
  tanggal_pemeriksaan: props.catin.tanggal_pemeriksaan ?? '',
  tempat_pemeriksaan: props.catin.tempat_pemeriksaan ?? '',
  tinggi_badan: props.catin.tinggi_badan ?? '',
  berat_badan: props.catin.berat_badan ?? '',
  indeks_massa_tubuh: props.catin.indeks_massa_tubuh ?? '',
  pemeriksaan_hb: props.catin.pemeriksaan_hb ?? '',
  kadar_hemoglobin: props.catin.kadar_hemoglobin ?? '',
  LILA: props.catin.LILA ?? '',
  catin_wanita_merokok_terpapar: props.catin.catin_wanita_merokok_terpapar ?? '',
  catin_pria_merokok_terpapar: props.catin.catin_pria_merokok_terpapar ?? '',
  sumber_air_minum: props.catin.sumber_air_minum ?? '',
  fasilitas_BAB: props.catin.fasilitas_BAB ?? '',
  mendapatkan_tablet_tambah_darah: props.catin.mendapatkan_tablet_tambah_darah ?? '',
  meminum_table_tambah_darah: props.catin.meminum_table_tambah_darah ?? '',
  suplemen_makanan: props.catin.suplemen_makanan ?? '',
  penyuluhan_KIE: props.catin.penyuluhan_KIE ?? '',
  fasilitas_layanan_rujukan: props.catin.fasilitas_layanan_rujukan ?? '',
  fasilitas_bantuan_sosial: props.catin.fasilitas_bantuan_sosial ?? '',
  latitude: props.catin.latitude ?? '',
  longitude: props.catin.longitude ?? '',
});

const errors = ref<string[]>([]);

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Edit Data', href: `/catin/${props.catin.nik_catin1}/edit` }
];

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

const sumberAirOptions = [
  "Air kemasan/Isi ulang", "Ledeng/PAM", "Sumur bor/Pompa", "Sumur terlindungi",
  "Sumur tak terlindungi", "Mata air terlindungi", "Mata air tak terlindungi",
  "Air permukaan (sungai/danau/waduk/kolam/irigasi)", "Air hujan", "Lainnya"
];

const fasilitasBABOptions = [
  "Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL",
  "Jamban pada MCK komunal dengan leher angsa dan tangki/septik/IPAL", "Lainnya", "Tidak ada"
];

// Otomatis hitung IMT saat berat/tinggi berubah
watch(
  () => [form.berat_badan, form.tinggi_badan],
  ([berat, tinggi]) => {
    if (berat && tinggi) {
      const tinggiMeter = Number(tinggi) / 100;
      const imt = Number(berat) / (tinggiMeter * tinggiMeter);
      form.indeks_massa_tubuh = imt.toFixed(2);
    } else {
      form.indeks_massa_tubuh = '';
    }
  }
);

// Reset kadar hemoglobin jika pemeriksaan hb tidak "Ya"
watch(() => form.pemeriksaan_hb, (val) => {
  if (val !== 'Ya') form.kadar_hemoglobin = '';
});

const submitForm = () => {
  form.put(`/catin/${props.catin.nik_catin1}`, {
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
  <Head title="Edit Data Catin" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="container mt-5">
      <h2 class="mb-4">Edit Data Catin</h2>

      <div v-if="errors.length" class="alert alert-danger">
        <ul>
          <li v-for="(error, idx) in errors" :key="idx">{{ error }}</li>
        </ul>
      </div>

      <form @submit.prevent="submitForm">

        <div class="mb-3">
          <label class="form-label">NIK Catin 1</label>
          <input v-model="form.nik_catin1" type="text" class="form-control" disabled />
        </div>

        <div class="mb-3">
          <label class="form-label">NIK Catin 2</label>
          <input v-model="form.nik_catin2" type="text" class="form-control" disabled />
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Kunjungan</label>
          <input v-model="form.tanggal_kunjungan" type="date" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Pernikahan</label>
          <input v-model="form.tanggal_pernikahan" type="date" class="form-control" required />
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Pemeriksaan</label>
          <input v-model="form.tanggal_pemeriksaan" type="date" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Tempat Pemeriksaan</label>
          <select v-model="form.tempat_pemeriksaan" class="form-control">
            <option value="">-- Pilih --</option>
            <option value="Puskesmas">Puskesmas</option>
            <option value="Rumah Sakit">Rumah Sakit</option>
            <option value="Bidan">Bidan</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Tinggi Badan (cm)</label>
          <input v-model="form.tinggi_badan" type="number" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Berat Badan (kg)</label>
          <input v-model="form.berat_badan" type="number" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Indeks Massa Tubuh (IMT)</label>
          <input v-model="form.indeks_massa_tubuh" type="number" class="form-control" readonly />
        </div>

        <div class="mb-3">
          <label class="form-label">Apakah Catin melakukan pemeriksaan hemoglobin (HB)?</label>
          <select v-model="form.pemeriksaan_hb" class="form-control">
            <option value="">-- Pilih --</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>

        <div v-if="form.pemeriksaan_hb === 'Ya'" class="mb-3">
          <label class="form-label">Kadar Hemoglobin</label>
          <input v-model="form.kadar_hemoglobin" type="number" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Lingkar Lengan Atas (LILA)</label>
          <input v-model="form.LILA" type="number" class="form-control" />
        </div>


        <div class="mb-3">
          <label class="form-label">Apakah Catin Wanita merokok/terpapar rokok?</label>
          <select v-model="form.catin_wanita_merokok_terpapar" class="form-control">
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Apakah Catin Pria merokok/terpapar rokok?</label>
          <select v-model="form.catin_pria_merokok_terpapar" class="form-control">
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Sumber Air Minum Utama</label>
          <select v-model="form.sumber_air_minum" class="form-control">
            <option v-for="option in sumberAirOptions" :key="option" :value="option">{{ option }}</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Fasilitas Buang Air Besar</label>
          <select v-model="form.fasilitas_BAB" class="form-control">
            <option v-for="option in fasilitasBABOptions" :key="option" :value="option">{{ option }}</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Mendapatkan Tablet Tambah Darah?</label><br />
          <input v-model="form.mendapatkan_tablet_tambah_darah" type="radio" name="tambah_darah" value="Ya" /> Ya
          <input v-model="form.mendapatkan_tablet_tambah_darah" type="radio" name="tambah_darah" value="Tidak" /> Tidak
        </div>

        <div class="mb-3">
          <label class="form-label">Meminum Tablet Tambah Darah?</label><br />
          <input v-model="form.meminum_table_tambah_darah" type="radio" name="minum_darah" value="Ya" /> Ya
          <input v-model="form.meminum_table_tambah_darah" type="radio" name="minum_darah" value="Tidak" /> Tidak
        </div>

        <div class="mb-3">
          <label class="form-label">Suplemen Makanan?</label><br />
          <input v-model="form.suplemen_makanan" type="radio" name="suplemen" value="Ya" /> Ya
          <input v-model="form.suplemen_makanan" type="radio" name="suplemen" value="Tidak" /> Tidak
        </div>

        <div class="mb-3">
          <label class="form-label">Penyuluhan KIE</label>
          <input v-model="form.penyuluhan_KIE" type="text" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Fasilitas Layanan Rujukan</label>
          <input v-model="form.fasilitas_layanan_rujukan" type="text" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Fasilitas Bantuan Sosial</label>
          <input v-model="form.fasilitas_bantuan_sosial" type="text" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Longitude</label>
          <input v-model="form.longitude" type="text" class="form-control" readonly />
        </div>

        <div class="mb-3">
          <label class="form-label">Latitude</label>
          <input v-model="form.latitude" type="text" class="form-control" readonly />
        </div>

        <button type="submit" class="btn btn-primary">Perbarui Data</button>
      </form>
    </div>
  </AppLayout>
</template>
