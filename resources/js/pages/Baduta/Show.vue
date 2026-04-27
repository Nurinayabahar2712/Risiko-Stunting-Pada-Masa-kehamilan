<script setup lang="ts">
import { ref,computed } from 'vue';
import { usePage, Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import TambahKunjungan from "./TambahKunjungan.vue";
import Chartbadutakunjungan from '@/components/Chartbadutakunjungan.vue';

interface Kunjungan {
  id: number;
  tanggal_kunjungan: string;
  berat_badan: string;
  tinggi_badan: string;
  menggunakan_alat_kontrasepsi: string;
  sumber_air_minum: string;
  fasilitas_BAB: string;
  asi_eksklusif: string;
  imunisasi_hepatitis_B: string;
  meerokok_terpapar: string;
  mengisi_KKA: string;
  longitude: string;
  latitude: string;
  kehadiran_posyandu: string;
  penyuluhan_KIE: string;
  fasilitas_bantuan_sosial: string;
}

// Interface Baduta disesuaikan dengan fields dari create
interface Baduta {
  nama: string;
  nik: string;
  tanggal_lahir: string;
  usia: number;
  jenis_kelamin: string;
  berat_badan: string | number | null;
  tinggi_badan: string | number | null;
  asi_eksklusif: string;
  imunisasi_hepatitis_B: string;
  mengisi_KKA_status: string;
  mengisi_KKA_detail: string;
  meerokok_terpapar: string;
  nama_ibu: string;
  nik_ibu: string;
  tanggal_lahir_ibu: string;
  usia_ibu: number;
  no_hp: string;
  alamat: string;
  jumlah_anak_kandung: number;
  tanggal_lahir_anak_terakhir: string;
  menggunakan_alat_kontrasepsi: string;
  sumber_air_minum: string;
  fasilitas_BAB: string;
  kehadiran_posyandu: string;
  penyuluhan_KIE: string;
  fasilitas_bantuan_sosial: string;
  stunting: string;
  noasuh: string;

  // Tambahan imunisasi & metode_kb sesuai create
  metode_kb?: string;
  imunisasi_bcg?: string;
  imunisasi_polio_tetes_1?: string;
  imunisasi_dpt_hb_hib_1?: string;
  imunisasi_polio_tetes_2?: string;
  imunisasi_rota_virus_1?: string;
  imunisasi_pcv_1?: string;
  imunisasi_dpt_hb_hib_2?: string;
  imunisasi_polio_tetes_3?: string;
  imunisasi_rota_virus_2?: string;
  imunisasi_pcv_2?: string;
  imunisasi_dpt_hb_hib_3?: string;
  imunisasi_polio_tetes_4?: string;
  imunisasi_rota_virus_3?: string;
  imunisasi_polio_suntik_ipv_1?: string;
  imunisasi_campak_rubella_mr?: string;
  imunisasi_polio_suntik_ipv_2?: string;
  imunisasi_pcv_3?: string;

  kunjungan: Kunjungan[];
}

function formatTanggal(tanggal: string): string {
  if (!tanggal) return '-';
  const date = new Date(tanggal);
  if (isNaN(date.getTime())) return tanggal; // fallback tampil apa adanya
  return date.toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  });
}

const { props } = usePage<{
  auth: { user: { role: string } };
}>();
const user = props.auth.user;
const baduta = props.baduta as Baduta;
const stunting = baduta.stunting;
const kunjungan = baduta.kunjungan || [];

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Baduta', href: '/baduta' },
  { title: 'Detail Data Baduta', href: `/baduta/${baduta.nik}` },
];
const hasImunisasi = computed(() => {
  return !!(
    baduta.imunisasi_bcg ||
    baduta.imunisasi_polio_tetes_1 ||
    baduta.imunisasi_dpt_hb_hib_1 ||
    baduta.imunisasi_polio_tetes_2 ||
    baduta.imunisasi_rota_virus_1 ||
    baduta.imunisasi_pcv_1 ||
    baduta.imunisasi_dpt_hb_hib_2 ||
    baduta.imunisasi_polio_tetes_3 ||
    baduta.imunisasi_rota_virus_2 ||
    baduta.imunisasi_pcv_2 ||
    baduta.imunisasi_dpt_hb_hib_3 ||
    baduta.imunisasi_polio_tetes_4 ||
    baduta.imunisasi_rota_virus_3 ||
    baduta.imunisasi_polio_suntik_ipv_1 ||
    baduta.imunisasi_campak_rubella_mr ||
    baduta.imunisasi_polio_suntik_ipv_2 ||
    baduta.imunisasi_pcv_3
  );
});

const showForm = ref(false);
const handleTambahKunjungan = () => {
  showForm.value = true;
};

const displayData = (value: any) => value !== null && value !== undefined && value !== '' ? value : 'Belum diisi';
</script>

<template>
  <Head title="Detail Baduta TPK" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 mt-6 shadow-md rounded-md mx-10 sm:mx-6 mb-6">

      <div v-if="showForm">
        <TambahKunjungan :penduduk_nik="baduta.nik" :nama="baduta.nama" />
      </div>

      <div v-else class="text-sm">
        <div class="flex flex-col md:flex-row justify-between">
          <!-- Biodata Baduta -->
          <div class="w-full md:w-1/2 pr-0 md:pr-4 mb-4 md:mb-0">
            <div class="border border-orange-400 rounded p-4">
              <h2 class="text-lg font-bold mb-4">BIODATA BADUTA</h2>
              <ul class="space-y-1">
                <li><strong>Nama:</strong> {{ displayData(baduta.nama) }}</li>
                <li><strong>NIK:</strong> {{ displayData(baduta.nik) }}</li>
                <li><strong>Tanggal Lahir:</strong> {{ formatTanggal(baduta.tanggal_lahir) }}</li>
                <li><strong>Usia:</strong> {{ displayData(baduta.usia) }}</li>
                <li><strong>Jenis Kelamin:</strong> {{ displayData(baduta.jenis_kelamin) }}</li>
                <li><strong>Berat Badan:</strong> {{ displayData(baduta.berat_badan) }} kg</li>
                <li><strong>Tinggi Badan:</strong> {{ displayData(baduta.tinggi_badan) }} cm</li>
                <li><strong>Pemberian ASI Eksklusif:</strong> {{ displayData(baduta.asi_eksklusif) }}</li>
                <li><strong>Pemberian Imunisasi Hepatitis B:</strong> {{ displayData(baduta.imunisasi_hepatitis_B) }}</li>


                <li>
                  <strong>Status Kartu Kembang Anak:</strong>
                  {{ baduta.mengisi_KKA_status ? baduta.mengisi_KKA_status : 'Belum diisi' }}
                </li>
                <li><strong>Terpapar Asap Rokok:</strong> {{ displayData(baduta.meerokok_terpapar) }}</li>
                <li><strong>Kehadiran Posyandu:</strong> {{ displayData(baduta.kehadiran_posyandu) }}</li>
                <li><strong>Penyuluhan/KIE:</strong> {{ displayData(baduta.penyuluhan_KIE) }}</li>
                <li><strong>Bantuan Sosial:</strong> {{ displayData(baduta.fasilitas_bantuan_sosial) }}</li>
                <li><strong>Stunting:</strong> {{ displayData(baduta.stunting) }}</li>
<li>
  <strong>No Telpon Orang Tua Asuh:</strong>
  <a
    :href="`https://wa.me/${baduta.noasuh.replace('+', '')}`"
    target="_blank"
    class="inline-flex items-center gap-1 bg-green-500 text-white px-2 py-1 rounded text-sm font-medium hover:bg-green-600 transition"
  >
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
      <path d="M20.52 3.48a11.94 11.94 0 0 0-16.9 0c-3.37 3.37-4.27 8.4-2.2 12.6L.61 23.39l7.51-1.97a11.94 11.94 0 0 0 12.4-2.2 11.94 11.94 0 0 0 0-16.9ZM12 20.21a9.21 9.21 0 0 1-4.71-1.29l-.34-.2-4.45 1.17 1.18-4.33-.22-.36a9.21 9.21 0 1 1 8.54 4.99Zm4.55-6.89c-.25-.13-1.45-.71-1.67-.8s-.39-.13-.55.13-.63.8-.77.96-.28.19-.52.06a7.5 7.5 0 0 1-2.22-1.37 8.41 8.41 0 0 1-1.57-1.95c-.16-.27 0-.42.12-.55.12-.12.27-.32.4-.48s.18-.28.27-.46a.51.51 0 0 0 0-.49c-.07-.13-.52-1.25-.71-1.7s-.38-.4-.52-.41h-.45a.87.87 0 0 0-.63.3 2.65 2.65 0 0 0-.83 2 4.61 4.61 0 0 0 .97 2.4 10.58 10.58 0 0 0 4.08 3.43 5.62 5.62 0 0 0 1.36.5 3.29 3.29 0 0 0 1.51.1 2.51 2.51 0 0 0 1.63-1.14 2.09 2.09 0 0 0 .15-1.14c-.06-.09-.22-.13-.47-.26Z"/>
    </svg>
    WhatsApp
  </a>
</li>


              </ul>
            </div>
          </div>

          <!-- Biodata Ibu -->
          <div class="w-full md:w-1/2 pl-0 md:pl-4">
            <div class="border border-orange-400 rounded p-4">
              <h2 class="text-lg font-bold mb-4">BIODATA IBU</h2>
              <ul class="space-y-1">
                <li><strong>Nama:</strong> {{ displayData(baduta.nama_ibu) }}</li>
                <li><strong>NIK:</strong> {{ displayData(baduta.nik_ibu) }}</li>
                <li><strong>Tanggal Lahir:</strong> {{ formatTanggal(baduta.tanggal_lahir_ibu) }}</li>
                <li><strong>Usia:</strong> {{ displayData(baduta.usia_ibu) }} tahun</li>
                <li><strong>No Hp:</strong> {{ displayData(baduta.no_hp) }}</li>
                <li><strong>Alamat:</strong> {{ displayData(baduta.alamat) }}</li>
                <li><strong>Jumlah Anak Kandung:</strong> {{ displayData(baduta.jumlah_anak_kandung) }}</li>
                <li><strong>Tanggal Lahir Anak Terakhir:</strong> {{ formatTanggal(baduta.tanggal_lahir_anak_terakhir) }}</li>
                <li><strong>Penggunaan KB:</strong> {{ displayData(baduta.menggunakan_alat_kontrasepsi) }}</li>
                <li><strong>Metode KB:</strong> {{ baduta.metode_kb ? baduta.metode_kb : 'Belum diisi' }}</li>
                <li><strong>Sumber Air Minum:</strong> {{ displayData(baduta.sumber_air_minum) }}</li>
                <li><strong>Fasilitas BAB:</strong> {{ displayData(baduta.fasilitas_BAB) }}</li>

              </ul>
            </div>
          </div>
        </div>

        <!-- Imunisasi Rutin (Tambahan detail imunisasi dari create) -->
       <div v-if="hasImunisasi" class="mt-6 border border-orange-400 rounded p-4">
  <h2 class="text-lg font-bold mb-4">IMUNISASI RUTIN</h2>
  <ul class="grid grid-cols-2 gap-2 text-sm">
    <li><strong>Imunisasi BCG:</strong> {{ displayData(baduta.imunisasi_bcg) }}</li>
    <li><strong>Polio Tetes 1:</strong> {{ displayData(baduta.imunisasi_polio_tetes_1) }}</li>
    <li><strong>DPT-HB-Hib 1:</strong> {{ displayData(baduta.imunisasi_dpt_hb_hib_1) }}</li>
    <li><strong>Polio Tetes 2:</strong> {{ displayData(baduta.imunisasi_polio_tetes_2) }}</li>
    <li><strong>Rota Virus 1:</strong> {{ displayData(baduta.imunisasi_rota_virus_1) }}</li>
    <li><strong>PCV 1:</strong> {{ displayData(baduta.imunisasi_pcv_1) }}</li>
    <li><strong>DPT-HB-Hib 2:</strong> {{ displayData(baduta.imunisasi_dpt_hb_hib_2) }}</li>
    <li><strong>Polio Tetes 3:</strong> {{ displayData(baduta.imunisasi_polio_tetes_3) }}</li>
    <li><strong>Rota Virus 2:</strong> {{ displayData(baduta.imunisasi_rota_virus_2) }}</li>
    <li><strong>PCV 2:</strong> {{ displayData(baduta.imunisasi_pcv_2) }}</li>
    <li><strong>DPT-HB-Hib 3:</strong> {{ displayData(baduta.imunisasi_dpt_hb_hib_3) }}</li>
    <li><strong>Polio Tetes 4:</strong> {{ displayData(baduta.imunisasi_polio_tetes_4) }}</li>
    <li><strong>Rota Virus 3:</strong> {{ displayData(baduta.imunisasi_rota_virus_3) }}</li>
    <li><strong>Polio Suntik (IPV) 1:</strong> {{ displayData(baduta.imunisasi_polio_suntik_ipv_1) }}</li>
    <li><strong>Campak-Rubella (MR):</strong> {{ displayData(baduta.imunisasi_campak_rubella_mr) }}</li>
    <li><strong>Polio Suntik (IPV) 2:</strong> {{ displayData(baduta.imunisasi_polio_suntik_ipv_2) }}</li>
    <li><strong>PCV 3:</strong> {{ displayData(baduta.imunisasi_pcv_3) }}</li>
  </ul>
</div>


        <!-- Riwayat Kunjungan dan Grafik -->
        <div v-if="stunting && stunting.trim().toLowerCase() === 'ya'" class="mt-6 border border-orange-400 rounded p-4">
          <h2 class="text-lg text-center font-bold mb-4">Tabel Kunjungan</h2>

          <div v-if="Array.isArray(baduta.kunjungan) && baduta.kunjungan.length > 0">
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
                  <tr v-for="(item, index) in baduta.kunjungan" :key="item.id" class="border-b">
                    <td class="border border-orange-500 px-4 py-1">Kunjungan ke-{{ index + 1 }}</td>
                    <td class="border border-orange-500 px-4 py-1">{{ formatTanggal(item.tanggal_kunjungan) }}</td>
                    <td class="border border-orange-500 px-4 py-1">
                      <Link
                        :href="`/baduta/${baduta.nik}/kunjungan/${item.id}`"
                        class="text-blue-600 hover:underline"
                      >
                        Detail &gt;&gt;
                      </Link>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div v-else class="text-sm text-gray-500">
            Belum ada data kunjungan.
          </div>

          <div class="mt-15 md-0">
            <h2 class="text-lg text-center font-bold">Grafik Perkembangan Baduta</h2>
            <Chartbadutakunjungan :kunjungan="kunjungan" />
          </div>

          <div class="mt-4">
            <div class="flex justify-end">
              <button
                v-if="$page.props.auth.user.role === 'TPK'"
                @click="handleTambahKunjungan"
                class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-1 rounded"
              >
                Tambah Kunjungan
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<style scoped>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
.animate-fade-in {
  animation: fadeIn 1s ease-in;
}
</style>