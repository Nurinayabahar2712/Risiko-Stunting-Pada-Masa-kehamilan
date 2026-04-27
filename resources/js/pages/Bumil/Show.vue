<script setup lang="ts">
import { usePage, Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import Chartbumilkunjungan from '../../components/Chartbumilkunjungan.vue';
import type { BreadcrumbItem } from '@/types';

// --- PERBAIKAN TIPE DATA DI SINI ---
interface Kunjungan {
  id: number;
  tanggal_kunjungan: string;
  usia_kehamilan: number; // <--- UBAH JADI NUMBER (Supaya cocok dengan Grafik)
  TUF: string; // Biarkan string dulu jika tidak error, atau ubah number jika grafik butuh
  tinggi_badan: string;
  berat_badan_sebelum_hamil: string;
  berat_badan_saat_ini: string;
  indeks_massa_tubuh: string;
  kadar_hemoglobin: string;
  LILA: string;
  menggunakan_alat_kontrasepsi: string;
  sumber_air_minum: string;
  fasilitas_BAB: string;
  merokok_terpapar: string;
  mendapatkan_tablet_tambah_darah: string;
  meminum_tablet_tambah_darah: string;
  penyuluhan_KIE: string;
  fasilitas_layanan_rujukan: string;
  fasilitas_bantuan_sosial: string;
  riwayat_penyakit?: string;
  sudah_dapat_info_kontrasepsi?: string;
  metode_kontrasepsi_dipilih?: string[];
}

interface Bumil {
  nama: string;
  nik: string;
  tanggal_lahir: string;
  usia: number;
  no_hp: string;
  jenis_kelamin: string;
  usia_kehamilan: number;
  jumlah_anak_kandung: number;
  tgl_lahir_ank_terakhir: string;
  berat_badan_saat_ini: string;
  tinggi_badan: string;
  indeks_massa_tubuh: string;
  LILA: string;
  kadar_hemoglobin: string;
  menggunakan_alat_kontrasepsi: string;
  sumber_air_minum: string;
  fasilitas_BAB: string;
  merokok_terpapar: string;
  mendapatkan_tablet_tambah_darah: string;
  meminum_table_tambah_darah: string;
  penyuluhan_KIE: string;
  fasilitas_layanan_rujukan: string;
  fasilitas_bantuan_sosial: string;
  stunting: string;
  riwayat_penyakit?: string;
  sudah_dapat_info_kontrasepsi?: string;
  metode_kontrasepsi_dipilih?: string[];
  kunjungan: Kunjungan[];
}

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Bumil', href: '/bumil' },
  { title: 'Detail Data Bumil', href: '/bumil' },
];

const { props } = usePage();
const bumil = props.bumil as Bumil;
const kunjungan = props.kunjungan as Kunjungan[];
</script>

<template>
  <Head title="Detail BUMIL" />
  
  <AppLayout :breadcrumbs="breadcrumbs">

    <div class="p-6 mt-6 shadow-md rounded-md mx-10 sm:mx-6 text-sm mb-6">
      
      <div>
        <div class="mt-0 border border-orange-400 rounded p-4">
          <h2 class="text-lg font-bold text-center mb-4">DATA IBU HAMIL</h2>
          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm ml-0 sm:ml-40">
            <li><strong>Nama:</strong> {{ bumil.nama }}</li>
            <li><strong>NIK:</strong> {{ bumil.nik }}</li>
            <li><strong>No Hp:</strong> {{ bumil.no_hp }}</li>
            <li><strong>Tanggal Lahir:</strong> {{ bumil.tanggal_lahir }}</li>
            <li><strong>Usia:</strong> {{ bumil.usia }} tahun</li>
            <li><strong>Jenis Kelamin:</strong> {{ bumil.jenis_kelamin }}</li>
            <li><strong>Usia Kehamilan:</strong> {{ bumil.usia_kehamilan }} minggu</li>
            <li><strong>Jumlah Anak Kandung:</strong> {{ bumil.jumlah_anak_kandung }}</li>
            <li><strong>Tanggal Lahir Anak Terakhir:</strong> {{ bumil.tgl_lahir_ank_terakhir }}</li>
            <li><strong>Berat Badan Saat Ini:</strong> {{ bumil.berat_badan_saat_ini }} kg</li>
            <li><strong>Tinggi Badan:</strong> {{ bumil.tinggi_badan }} cm</li>
            <li><strong>Indeks Massa Tubuh:</strong> {{ bumil.indeks_massa_tubuh }}</li>
            <li><strong>LILA:</strong> {{ bumil.LILA }} cm</li>
            <li><strong>Kadar Hemoglobin:</strong> {{ bumil.kadar_hemoglobin }} g/dL</li>
            <li><strong>Penggunaan Alat Kontrasepsi:</strong> {{ bumil.menggunakan_alat_kontrasepsi }}</li>
            <li><strong>Riwayat Penyakit:</strong> {{ bumil.riwayat_penyakit ?? '-' }}</li>
          </ul>
        </div>

        <div class="w-full md:w-full pl-0 md:pl-4"></div>

        <div class="mt-6 border border-orange-400 rounded p-4">
          
          <h3 class="text-lg text-center font-bold mb-4">RIWAYAT KUNJUNGAN</h3>
          
          <div v-if="Array.isArray(bumil.kunjungan) && bumil.kunjungan.length > 0">
            <div class="overflow-x-auto border border-orange-100 rounded-lg shadow">
              <table class="min-w-full border-collapse border border-orange-500">
                <thead>
                  <tr class="bg-orange-500">
                    <th class="border border-orange-500 px-4 py-1 text-white text-sm font-normal">Kunjungan ke-</th>
                    <th class="border border-orange-500 px-4 py-1 text-white text-sm font-normal">Tanggal Kunjungan</th>
                    <th class="border border-orange-500 px-4 py-1 text-white text-sm font-normal">Detail</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, index) in bumil.kunjungan" :key="item.id" class="border-b">
                    <td class="border border-orange-500 px-4 py-1">Kunjungan ke-{{ index + 1 }}</td>
                    <td class="border border-orange-500 px-4 py-1">{{ item.tanggal_kunjungan }}</td>
                    <td class="border border-orange-500 px-4 py-1">
                      <Link :href="`/bumil/${bumil.nik}/kunjungan/${item.id}`" class="text-blue-600 hover:underline">Lihat Detail</Link>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div v-else class="text-sm text-gray-600">Belum ada data kunjungan.</div>

          <div class="mt-4"> 
            <h3 class="text-lg text-center font-bold mt-4 mb-4">GRAFIK KUNJUNGAN</h3>
            
            <Chartbumilkunjungan 
                :kunjungan="kunjungan || []"
                :data-awal="bumil" />
          </div>

          <div class="mt-4 flex justify-end">
            <Link 
              :href="`/bumil/${bumil.nik}/tambah-kunjungan`" 
              class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-1 rounded inline-block text-center"
            >
              Tambah Kunjungan
            </Link>
          </div>
          
        </div>
      </div>
    </div>

  </AppLayout>
</template>

<style scoped>
/* Style tetap sama */
</style>