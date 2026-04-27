<script setup lang="ts">
import { usePage, Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

interface Penduduk {
  nik: string;
  nama: string;
  tanggal_lahir: string;
  jenis_kelamin: string;
  alamat: string;
  no_hp: string;
  usia: number;
}

interface Catin {
  catin1: Penduduk;
  catin2: Penduduk;
  tanggal_kunjungan?: string;
  tanggal_pernikahan: string;
  tanggal_pemeriksaan?: string;
  tempat_pemeriksaan?: string;
  tinggi_badan: number;
  berat_badan: number;
  indeks_massa_tubuh: number;
  pemeriksaan_hb?: string;
  kadar_hemoglobin?: number;
  LILA: number;
  catin_wanita_merokok_terpapar?: string;
  catin_pria_merokok_terpapar?: string;
  sumber_air_minum?: string;
  fasilitas_BAB?: string;
  mendapatkan_tablet_tambah_darah?: string;
  meminum_tablet_tambah_darah?: string;
  suplemen_makanan?: string;
  penyuluhan_KIE?: string;
  fasilitas_layanan_rujukan?: string;
  fasilitas_bantuan_sosial?: string;

}

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Data Catin', href: '/catin' },
  { title: 'Detail Data Catin', href: '' },
];

const { props } = usePage();
const catin = props.catin as Catin;
</script>

<template>
  <Head title="Detail Catin" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 mt-6 shadow-md rounded-md mx-10 sm:mx-6 mb-6">
      <!-- Biodata Catin -->
      <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
        <!-- Catin 1 -->
        <div class="w-full md:w-1/2 flex flex-col">
          <div class="border border-orange-400 rounded p-4 flex-1">
            <h2 class="text-lg font-bold mb-4 text-center">CALON PENGANTIN 1</h2>
            <ul class="space-y-1 text-sm">
              <li><strong>Nama:</strong> {{ catin.catin1.nama }}</li>
              <li><strong>NIK:</strong> {{ catin.catin1.nik }}</li>
              <li><strong>Tanggal Lahir:</strong> {{ catin.catin1.tanggal_lahir }}</li>
              <li><strong>Jenis Kelamin:</strong> {{ catin.catin1.jenis_kelamin }}</li>
              <li><strong>Alamat:</strong> {{ catin.catin1.alamat }}</li>
              <li><strong>No HP:</strong> {{ catin.catin1.no_hp }}</li>
              <li><strong>Usia:</strong> {{ catin.catin1.usia }} tahun</li>
            </ul>
          </div>
        </div>

        <!-- Catin 2 -->
        <div class="w-full md:w-1/2 flex flex-col">
          <div class="border border-orange-400 rounded p-4 flex-1">
            <h2 class="text-lg font-bold mb-4 text-center">CALON PENGANTIN 2</h2>
            <ul class="space-y-1 text-sm">
              <li><strong>Nama:</strong> {{ catin.catin2.nama }}</li>
              <li><strong>NIK:</strong> {{ catin.catin2.nik }}</li>
              <li><strong>Tanggal Lahir:</strong> {{ catin.catin2.tanggal_lahir }}</li>
              <li><strong>Jenis Kelamin:</strong> {{ catin.catin2.jenis_kelamin }}</li>
              <li><strong>Alamat:</strong> {{ catin.catin2.alamat }}</li>
              <li><strong>No HP:</strong> {{ catin.catin2.no_hp }}</li>
              <li><strong>Usia:</strong> {{ catin.catin2.usia }} tahun</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Data Pernikahan & Kesehatan -->
<div class="mt-6 border border-orange-400 rounded p-4">
          <h2 class="text-lg font-bold text-center mb-4">IMUNISASI RUTIN</h2>
<ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm ml-0 sm:ml-40">
            <li><strong>Tanggal Pernikahan:</strong> {{ catin.tanggal_pernikahan }}</li>
            <li><strong>Tanggal Pemeriksaan:</strong> {{ catin.tanggal_pemeriksaan ?? '-' }}</li>
            <li><strong>Tempat Pemeriksaan:</strong> {{ catin.tempat_pemeriksaan ?? '-' }}</li>
            <li><strong>Tinggi Badan:</strong> {{ catin.tinggi_badan }} cm</li>
            <li><strong>Berat Badan:</strong> {{ catin.berat_badan }} kg</li>
            <li><strong>Indeks Massa Tubuh (IMT):</strong> {{ catin.indeks_massa_tubuh }}</li>
            <li><strong>Pemeriksaan HB:</strong> {{ catin.pemeriksaan_hb ?? '-' }}</li>
            <li><strong>Kadar Hemoglobin:</strong> {{ catin.kadar_hemoglobin ?? '-' }} g/dL</li>
            <li><strong>Lingkar Lengan Atas (LILA):</strong> {{ catin.LILA }} cm</li>
            <li><strong>Catin Wanita Merokok/Terpapar:</strong> {{ catin.catin_wanita_merokok_terpapar ?? '-' }}</li>
            <li><strong>Catin Pria Merokok/Terpapar:</strong> {{ catin.catin_pria_merokok_terpapar ?? '-' }}</li>
            <li><strong>Sumber Air Minum:</strong> {{ catin.sumber_air_minum ?? '-' }}</li>
            <li><strong>Fasilitas BAB:</strong> {{ catin.fasilitas_BAB ?? '-' }}</li>
            <li><strong>Mendapatkan Tablet Tambah Darah:</strong> {{ catin.mendapatkan_tablet_tambah_darah ?? '-' }}</li>
            <li><strong>Meminum Tablet Tambah Darah:</strong> {{ catin.meminum_tablet_tambah_darah ?? '-' }}</li>
            <li><strong>Suplemen Makanan:</strong> {{ catin.suplemen_makanan ?? '-' }}</li>
            <li><strong>Penyuluhan KIE:</strong> {{ catin.penyuluhan_KIE ?? '-' }}</li>
            <li><strong>Fasilitas Layanan Rujukan:</strong> {{ catin.fasilitas_layanan_rujukan ?? '-' }}</li>
            <li><strong>Fasilitas Bantuan Sosial:</strong> {{ catin.fasilitas_bantuan_sosial ?? '-' }}</li>
          </ul>
        </div>
      </div>
  </AppLayout>
</template>



<style scoped>

</style>