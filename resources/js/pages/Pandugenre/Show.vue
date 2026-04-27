<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import type { BreadcrumbItem } from '@/types';
import PerkembanganChart from '@/components/PerkembanganChart.vue';
import { PlusCircleIcon } from '@heroicons/vue/24/solid';
interface Pandugenre {
  nama: string;
  nik: string;
  tanggal_lahir: string;
  usia: string;
  jenis_kelamin: string;
  berat_badan: string;
  panjang_badan: string;
  lingkar_kepala: string;
  lingkar_lengan: string;
  alamat: string;
  no_hp: string;
}

interface Kunjungan {
  id: number;
  tanggal_kunjungan: string;
  berat_badan: string;
  panjang_badan?: string;
  lingkar_kepala?: string;
  lingkar_lengan?: string;
}

const { props } = usePage();
const kunjungan = props.kunjungan as Kunjungan[];
const pandugenre = props.pandugenre as Pandugenre;

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Pandu Genre', href: '/pandu-genre' },
  { title: 'Detail Data', href: `/pandu-genre/${pandugenre.nik}` },
];
</script>

<template>
  <Head title="Detail Pandu Genre" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 mt-6 shadow-md rounded-md mx-10 sm:mx-6 mb-6">
      <div class="flex flex-col md:flex-row justify-between gap-6">
        <!-- Biodata Baduta -->
        <section class="w-full md:w-1/2 border border-orange-400 rounded p-4">
          <h2 class="text-lg font-bold mb-4 text-sm">BIODATA BADUTA</h2>
          <ul class="space-y-1 text-sm">
            <li><strong>Nama:</strong> {{ pandugenre.nama }}</li>
            <li><strong>NIK:</strong> {{ pandugenre.nik }}</li>
            <li><strong>Tanggal Lahir:</strong> {{ pandugenre.tanggal_lahir }}</li>
            <li><strong>Usia:</strong> {{ pandugenre.usia }}</li>
            <li><strong>Jenis Kelamin:</strong> {{ pandugenre.jenis_kelamin }}</li>
            <li><strong>Alamat:</strong> {{ pandugenre.alamat }}</li>
            <li><strong>No Hp:</strong> {{ pandugenre.no_hp }}</li>
          </ul>
        </section>

        <!-- Data Ukuran Baduta -->
        <section class="w-full md:w-1/2 border border-orange-400 rounded p-4">
          <h2 class="text-lg font-bold mb-4 text-sm">DATA UKURAN BADUTA</h2>
          <ul class="space-y-1 text-sm">
             <li><strong>Berat Badan:</strong> {{ pandugenre.berat_badan }} kg</li>
            <li><strong>Panjang Badan:</strong> {{ pandugenre.panjang_badan }} cm</li>
            <li><strong>Lingkar Kepala:</strong> {{ pandugenre.lingkar_kepala}} cm</li>
            <li><strong>Ling  kar Lengan:</strong> {{ pandugenre.lingkar_lengan}} cm</li>
          </ul>
        </section>
      </div>

      <section class="mt-6 border border-orange-400 rounded p-4">
        <h2 class="text-lg font-bold mb-4 text-sm">Kunjungan</h2>
        <div v-if="kunjungan.length > 0" class="overflow-x-auto border border-orange-500 rounded-lg shadow">
          <table class="min-w-full border-collapse border border-orange-500">
            <thead>
              <tr class="bg-orange-500">
                <th class="border border-orange-500 px-4 py-1 text-white text-sm font-normal">Kunjungan ke-</th>
                <th class="border border-orange-500 px-4 py-1 text-white text-sm font-normal">Tanggal Kunjungan</th>
                <th class="border border-orange-500 px-4 py-1 text-white text-sm font-normal">Detail</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(item, index) in kunjungan" :key="item.id" class="border-b">
                <td class="border border-orange-500 px-4 py-1 text-sm">Kunjungan ke-{{ index + 1 }}</td>
                <td class="border border-orange-500 px-4 py-1 text-sm">{{ item.tanggal_kunjungan }}</td>
                <td class="border border-orange-500 px-4 py-1 text-sm">
                  <Link
                    :href="`/pandu-genre/${pandugenre.nik}/kunjungan/${item.id}`"
                    class="text-blue-600 hover:underline"
                  >
                    Detail &gt;&gt;
                  </Link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-else class="text-sm text-gray-500">
          Belum ada data kunjungan.
        </div>
        <h2 class="text-lg font-bold my-5 text-sm">Grafik Perkembangan Baduta</h2>
        <PerkembanganChart :kunjungan="kunjungan" />
        <div class="flex justify-end mt-4">
        <Link
          :href="`/pandu-genre/${pandugenre.nik}/kunjungan/create`"
          class="flex items-center gap-2 bg-[#071556] hover:bg-[#1f1e5e] text-white text-sm px-4 py-2 rounded shadow"
        >
         <PlusCircleIcon class="w-5 h-5" /> Tambah Kunjungan
        </Link>
      </div>
      </section>

      
    </div>
  </AppLayout>
</template>
