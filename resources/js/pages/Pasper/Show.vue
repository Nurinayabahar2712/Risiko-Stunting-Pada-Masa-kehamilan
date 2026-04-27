<script setup lang="ts">
import { usePage, Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

interface Pasper {
  nama: string;
  nik: string;
  tanggal_lahir: string;
  usia: number;
  jenis_kelamin: string;
  alamat: string;
  no_hp: string;

  tanggal_persalinan: string;
  tempat_persalinan: string;
  penolong_persalinan: string;
  cara_persalinan: string;
  keadaan_bayi: string;
  komplikasi_nifas?: string;
  komplikasi_detail?: string[]; // array
  komplikasi_lainnya?: string;
  menggunakan_alat_kontrasepsi: string;
  metode_kb?: string;
  alasan_ber_kb?: string;
  alasan_tidak_kb?: string;
  meerokok_terpapar: string;
  sumber_air_minum: string;
  fasilitas_BAB: string;
  mendapatkan_tablet_tambah_darah?: string;
  meminum_table_tambah_darah?: string;
  penyuluhan_KIE?: string;
  fasilitas_layanan_rujukan?: string;
}

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Pasca Persalinan', href: '/pasper' },
  { title: 'Detail Data Pasca Persalinan', href: '/pasper' },
];

const { props } = usePage();
const pasper = props.pasper as Pasper;

function formatArray(arr?: string[]): string {
  if (!arr || arr.length === 0) return '-';
  return arr.join(', ');
}

function emptyToDash(value?: string | null): string {
  if (value === null || value === undefined || value === '') return '-';
  return value;
}
</script>

<template>
  <Head title="Detail Pasca Persalinan" />
  <AppLayout :breadcrumbs="breadcrumbs">
     <div class="p-6 border rounded-md border-orange-400 mx-5 mb-4 mt-4">
      <h2 class="text-lg font-bold text-left mb-4">BIODATA PASCA PERSALINAN</h2>
      <ul class="space-y-1 text-sm">
        <li><strong>Nama:</strong> {{ emptyToDash(pasper.nama) }}</li>
        <li><strong>NIK:</strong> {{ emptyToDash(pasper.nik) }}</li>
        <li><strong>Tanggal Lahir:</strong> {{ emptyToDash(pasper.tanggal_lahir) }}</li>
        <li><strong>Jenis Kelamin:</strong> {{ emptyToDash(pasper.jenis_kelamin) }}</li>
        <li><strong>Usia:</strong> {{ pasper.usia ?? '-' }} tahun</li>
        <li><strong>Alamat:</strong> {{ emptyToDash(pasper.alamat) }}</li>
        <li><strong>No HP:</strong> {{ emptyToDash(pasper.no_hp) }}</li>
      </ul>

      <h2 class="text-lg font-bold mt-6 mb-4">DATA PERSALINAN</h2>
      <ul class="space-y-1 text-sm">
        <li><strong>Tanggal Persalinan:</strong> {{ emptyToDash(pasper.tanggal_persalinan) }}</li>
        <li><strong>Tempat Persalinan:</strong> {{ emptyToDash(pasper.tempat_persalinan) }}</li>
        <li><strong>Penolong Persalinan:</strong> {{ emptyToDash(pasper.penolong_persalinan) }}</li>
        <li><strong>Cara Persalinan:</strong> {{ emptyToDash(pasper.cara_persalinan) }}</li>
        <li><strong>Keadaan Bayi:</strong> {{ emptyToDash(pasper.keadaan_bayi) }}</li>
        
        <li><strong>Komplikasi Masa Nifas:</strong> {{ emptyToDash(pasper.komplikasi_nifas) }}</li>
        <li v-if="pasper.komplikasi_detail && pasper.komplikasi_detail.length > 0">
          <strong>Jenis Komplikasi:</strong> {{ formatArray(pasper.komplikasi_detail) }}
          <span v-if="pasper.komplikasi_detail.includes('Lain-lain') && pasper.komplikasi_lainnya">
            — {{ pasper.komplikasi_lainnya }}
          </span>
        </li>

        <li><strong>Menggunakan Alat Kontrasepsi:</strong> {{ emptyToDash(pasper.menggunakan_alat_kontrasepsi) }}</li>
        <li v-if="pasper.menggunakan_alat_kontrasepsi === 'Ya'"><strong>Metode KB:</strong> {{ emptyToDash(pasper.metode_kb) }}</li>
        <li v-if="pasper.menggunakan_alat_kontrasepsi === 'Ya'"><strong>Alasan Menggunakan KB:</strong> {{ emptyToDash(pasper.alasan_ber_kb) }}</li>
        <li v-if="pasper.menggunakan_alat_kontrasepsi === 'Tidak'"><strong>Alasan Tidak Menggunakan KB:</strong> {{ emptyToDash(pasper.alasan_tidak_kb) }}</li>
        
        <li><strong>Terpapar Asap Rokok:</strong> {{ emptyToDash(pasper.meerokok_terpapar) }}</li>
        <li><strong>Sumber Air Minum:</strong> {{ emptyToDash(pasper.sumber_air_minum) }}</li>
        <li><strong>Fasilitas BAB:</strong> {{ emptyToDash(pasper.fasilitas_BAB) }}</li>
        <li><strong>Mendapatkan Tablet Tambah Darah:</strong> {{ emptyToDash(pasper.mendapatkan_tablet_tambah_darah) }}</li>
        <li><strong>Meminum Tablet Tambah Darah:</strong> {{ emptyToDash(pasper.meminum_table_tambah_darah) }}</li>
        <li><strong>Penyuluhan KIE:</strong> {{ emptyToDash(pasper.penyuluhan_KIE) }}</li>
        <li><strong>Fasilitas Layanan Rujukan:</strong> {{ emptyToDash(pasper.fasilitas_layanan_rujukan) }}</li>
      </ul>
    </div>
  </AppLayout>
</template>
<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
.animate-fade-in {
  animation: fadeIn 1s ease-in;
}
</style>