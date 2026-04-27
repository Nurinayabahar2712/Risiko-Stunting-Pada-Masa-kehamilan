<script lang="ts" setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import { ref, onMounted } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps<{ 
  pasper: {
    penduduk_nik: string,
    tanggal_persalinan: string,
    tempat_persalinan: string,
    penolong_persalinan: string,
    cara_persalinan: string,
    keadaan_bayi: string,
    komplikasi_nifas: string,
    komplikasi_detail: string[],
    komplikasi_lainnya: string,
    menggunakan_alat_kontrasepsi: string,
    metode_kb: string,
    alasan_ber_kb: string,
    alasan_tidak_kb: string,
    meerokok_terpapar: string,
    sumber_air_minum: string,
    fasilitas_BAB: string,
    longitude: string,
    latitude: string,
    mendapatkan_tablet_tambah_darah: string,
    meminum_table_tambah_darah: string,
    penyuluhan_KIE: string,
    fasilitas_layanan_rujukan: string
  }
}>();

const form = useForm({
  penduduk_nik: props.pasper.penduduk_nik || '',
  tanggal_persalinan: props.pasper.tanggal_persalinan || '',
  tempat_persalinan: props.pasper.tempat_persalinan || '',
  penolong_persalinan: props.pasper.penolong_persalinan || '',
  cara_persalinan: props.pasper.cara_persalinan || '',
  keadaan_bayi: props.pasper.keadaan_bayi || '',
  komplikasi_nifas: props.pasper.komplikasi_nifas || '',
  komplikasi_detail: Array.isArray(props.pasper.komplikasi_detail) ? props.pasper.komplikasi_detail : [],
  komplikasi_lainnya: props.pasper.komplikasi_lainnya || '',
  menggunakan_alat_kontrasepsi: props.pasper.menggunakan_alat_kontrasepsi || '',
  metode_kb: props.pasper.metode_kb || '',
  alasan_ber_kb: props.pasper.alasan_ber_kb || '',
  alasan_tidak_kb: props.pasper.alasan_tidak_kb || '',
  meerokok_terpapar: props.pasper.meerokok_terpapar || '',
  sumber_air_minum: props.pasper.sumber_air_minum || '',
  fasilitas_BAB: props.pasper.fasilitas_BAB || '',
  longitude: props.pasper.longitude || '',
  latitude: props.pasper.latitude || '',
  mendapatkan_tablet_tambah_darah: props.pasper.mendapatkan_tablet_tambah_darah || '',
  meminum_table_tambah_darah: props.pasper.meminum_table_tambah_darah || '',
  penyuluhan_KIE: props.pasper.penyuluhan_KIE || '',
  fasilitas_layanan_rujukan: props.pasper.fasilitas_layanan_rujukan || ''
});

const sumberAirOptions = [
  "Air kemasan/Isi ulang", "Ledeng/PAM", "Sumur bor/Pompa", "Sumur terlindungi",
  "Sumur tak terlindungi", "Mata air terlindungi", "Mata air tak terlindungi",
  "Air permukaan (sungai/danau/waduk/kolam/irigasi)", "Air hujan", "Lainnya"
];

const fasilitasBABOptions = [
  "Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL",
  "Jamban pada MCK komunal dengan leher angsa dan tangki/septik/IPAL", 
  "Lainnya", "Tidak ada"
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

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Edit Data Persalinan', href: `/pasper/${props.pasper.penduduk_nik}/edit` },
];

const errors = ref<string[]>([]);

const submitForm = () => {
  form.put(`/pasper/${props.pasper.penduduk_nik}`, {
    onSuccess: () => {
      window.location.href = '/penduduk';
    },
    onError: () => {
      errors.value = Object.values(form.errors).flat();
    }
  });
};

function clearKomplikasiDetail() {
  form.komplikasi_detail = [];
  form.komplikasi_lainnya = '';
}
</script>

<template>
  <Head title="Edit Data Persalinan" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 space-y-4">
      <div v-if="errors.length" class="bg-red-100 text-red-700 p-4 rounded mb-6 border border-red-300 text-sm">
        <ul>
          <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
        </ul>
      </div>

      <div class="bg-[#071556] text-white text-lg font-semibold px-4 py-2 text-center rounded-t-lg">
        Form Pasca Persalinan
      </div>

      <form @submit.prevent="submitForm" class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 rounded-lg bg-white shadow-md text-sm">
        <input type="hidden" v-model="form.penduduk_nik" />

        <div>
          <label for="tanggal_persalinan" class="form-label font-normal text-sm">Tanggal Persalinan</label>
          <input v-model="form.tanggal_persalinan" type="date" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" id="tanggal_persalinan" required />
        </div>

        <div>
          <label for="tempat_persalinan" class="form-label font-normal text-sm">Tempat Persalinan</label>
          <select v-model="form.tempat_persalinan" id="tempat_persalinan" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" required>
            <option value="" disabled>Pilih tempat persalinan</option>
            <option value="Puskesmas">Puskesmas</option>
            <option value="Rumah Sakit">Rumah Sakit</option>
            <option value="Bidan">Bidan</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>

        <div>
          <label for="penolong_persalinan" class="form-label font-normal text-sm">Penolong Persalinan</label>
          <select v-model="form.penolong_persalinan" id="penolong_persalinan" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" required>
            <option value="" disabled>Pilih penolong persalinan</option>
            <option value="Dokter Spesialis Kandungan">Dokter Spesialis Kandungan</option>
            <option value="Dokter Umum">Dokter Umum</option>
            <option value="Bidan">Bidan</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>

        <div>
          <label for="cara_persalinan" class="form-label font-normal text-sm">Cara Persalinan</label>
          <select v-model="form.cara_persalinan" id="cara_persalinan" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" required>
            <option value="" disabled>Pilih cara persalinan</option>
            <option value="Normal">Normal</option>
            <option value="Tindakan/Caesar">Tindakan/Caesar</option>
          </select>
        </div>

        <div>
          <label for="keadaan_bayi" class="form-label font-normal text-sm">Keadaan Bayi</label>
          <select v-model="form.keadaan_bayi" id="keadaan_bayi" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm" required>
            <option value="" disabled>Pilih keadaan bayi</option>
            <option value="Sehat">Sehat</option>
            <option value="Meninggal">Meninggal</option>
          </select>
        </div>

        <div>
          <label class="form-label font-normal text-sm mb-1">Apakah ibu mengalami komplikasi pada masa nifas?</label>
          <select v-model="form.komplikasi_nifas" class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm" required>
            <option value="" disabled>Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>
        
        <div v-if="form.komplikasi_nifas === 'Ya'" class="mt-2 ml-4">
          <label class="form-label font-normal text-sm mb-1">Jenis komplikasi (boleh pilih lebih dari satu):</label>
          
          <div class="grid grid-cols-2 gap-x-6 gap-y-2 items-center">
            <div class="flex items-center">
              <input type="checkbox" id="pendarahan" value="Pendarahan" v-model="form.komplikasi_detail" />
              <label for="pendarahan" class="ml-2">Pendarahan</label>
            </div>

            <div class="flex items-center">
              <input type="checkbox" id="hipertensi" value="Hipertensi" v-model="form.komplikasi_detail" />
              <label for="hipertensi" class="ml-2">Hipertensi</label>
            </div>

            <div class="flex items-center">
              <input type="checkbox" id="infeksi" value="Infeksi" v-model="form.komplikasi_detail" />
              <label for="infeksi" class="ml-2">Infeksi</label>
            </div>

            <div class="flex items-center">
              <input type="checkbox" id="lainnya" value="Lain-lain" v-model="form.komplikasi_detail" />
              <label for="lainnya" class="ml-2">Lain-lain</label>

              <input
                v-if="form.komplikasi_detail.includes('Lain-lain')"
                v-model="form.komplikasi_lainnya"
                type="text"
                class="form-input border border-orange-300 rounded p-1 ml-2 text-sm"
                placeholder="Tuliskan komplikasi lain..."
              />
            </div>
          </div>
        </div>

        <div>
          <label class="form-label font-normal text-sm">Menggunakan Alat Kontrasepsi?</label>
          <select v-model="form.menggunakan_alat_kontrasepsi" class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm" required>
            <option value="" disabled>Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>

        <div v-if="form.menggunakan_alat_kontrasepsi === 'Ya'" class="mt-4 ml-4">
          <label class="form-label font-normal text-sm mb-1">Metode KB (pilih salah satu):</label>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <input type="radio" id="mow" value="MOW" v-model="form.metode_kb" />
              <label for="mow" class="ml-2">MOW</label>
            </div>
            <div>
              <input type="radio" id="mop" value="MOP" v-model="form.metode_kb" />
              <label for="mop" class="ml-2">MOP</label>
            </div>
            <div>
              <input type="radio" id="iud_akdr" value="IUD/AKDR" v-model="form.metode_kb" />
              <label for="iud_akdr" class="ml-2">IUD/AKDR</label>
            </div>
            <div>
              <input type="radio" id="implan" value="Implan/Susuk KB" v-model="form.metode_kb" />
              <label for="implan" class="ml-2">Implan/Susuk KB</label>
            </div>
            <div>
              <input type="radio" id="suntik" value="Suntik KB" v-model="form.metode_kb" />
              <label for="suntik" class="ml-2">Suntik KB</label>
            </div>
            <div>
              <input type="radio" id="pil" value="Pil KB" v-model="form.metode_kb" />
              <label for="pil" class="ml-2">Pil KB</label>
            </div>
            <div>
              <input type="radio" id="kondom" value="Kondom" v-model="form.metode_kb" />
              <label for="kondom" class="ml-2">Kondom</label>
            </div>
            <div>
              <input type="radio" id="mal" value="MAL (Metode Amenore Laktasi)" v-model="form.metode_kb" />
              <label for="mal" class="ml-2">MAL (Metode Amenore Laktasi)</label>
            </div>
          </div>

          <div class="mt-4">
            <label class="form-label font-normal text-sm mb-1">Alasan Ber KB:</label>
            <div>
              <input type="radio" id="tunda" value="Ingin Anak di tunda" v-model="form.alasan_ber_kb" />
              <label for="tunda" class="ml-2">Ingin Anak di tunda</label>
            </div>
            <div>
              <input type="radio" id="tidak_ingin" value="Tidak ingin anak lagi" v-model="form.alasan_ber_kb" />
              <label for="tidak_ingin" class="ml-2">Tidak ingin anak lagi</label>
            </div>
          </div>
        </div>

        <div v-if="form.menggunakan_alat_kontrasepsi === 'Tidak'" class="mt-4 ml-4">
          <label class="form-label font-normal text-sm mb-1">Sebutkan alasan tidak ingin menggunakan alat kontrasepsi:</label>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <input type="radio" id="alasan1" value="Ingin hamil/anak" v-model="form.alasan_tidak_kb" />
              <label for="alasan1" class="ml-2">Ingin hamil/anak</label>
            </div>
            <div>
              <input type="radio" id="alasan2" value="Tidak tahu tentang KB" v-model="form.alasan_tidak_kb" />
              <label for="alasan2" class="ml-2">Tidak tahu tentang KB</label>
            </div>
            <div>
              <input type="radio" id="alasan3" value="Alasan kesehatan" v-model="form.alasan_tidak_kb" />
              <label for="alasan3" class="ml-2">Alasan kesehatan</label>
            </div>
            <div>
              <input type="radio" id="alasan4" value="Efek samping/kegagalan KB" v-model="form.alasan_tidak_kb" />
              <label for="alasan4" class="ml-2">Efek samping/kegagalan KB</label>
            </div>
            <div>
              <input type="radio" id="alasan5" value="Tempat pelayanan jauh" v-model="form.alasan_tidak_kb" />
              <label for="alasan5" class="ml-2">Tempat pelayanan jauh</label>
            </div>
            <div>
              <input type="radio" id="alasan6" value="Alat/obat/cara KB tidak tersedia" v-model="form.alasan_tidak_kb" />
              <label for="alasan6" class="ml-2">Alat/obat/cara KB tidak tersedia</label>
            </div>
            <div>
              <input type="radio" id="alasan7" value="Biaya mahal" v-model="form.alasan_tidak_kb" />
              <label for="alasan7" class="ml-2">Biaya mahal</label>
            </div>
            <div>
              <input type="radio" id="alasan8" value="Tidak ada alat/obat/cara KB yang cocok" v-model="form.alasan_tidak_kb" />
              <label for="alasan8" class="ml-2">Tidak ada alat/obat/cara KB yang cocok</label>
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

        <div>
          <label class="form-label font-normal text-sm">Sumber Air Minum Utama:</label>
          <select v-model="form.sumber_air_minum" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm">
            <option value="" disabled>Pilih</option>
            <option v-for="option in sumberAirOptions" :key="option" :value="option">{{ option }}</option>
          </select>
        </div>

        <div>
          <label class="form-label font-normal text-sm">Fasilitas Buang Air Besar:</label>
          <select v-model="form.fasilitas_BAB" id="fasilitas_BAB" class="form-input w-full border border-orange-300 rounded p-2 py-1 text-sm">
            <option value="" disabled>Pilih</option>
            <option v-for="option in fasilitasBABOptions" :key="option" :value="option">{{ option }}</option>
          </select>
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
            <option value="">Pilih</option>
            <option value="Ya">Ya, Sedang di Proses</option>
            <option value="Ya">Ya, Sudah Mendapat Bantuan Sosial</option>
            <option value="Tidak">Tidak</option>
          </select>        
        </div>

       
        <div class="col-span-1 md:col-span-2 flex justify-end">
          <button type="submit" class="bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold px-5 py-2 rounded-lg shadow hover:shadow-lg hover:from-green-700 hover:to-green-800 transition duration-300 ease-in-out transform hover:-translate-y-0.5">Perbarui Data</button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<style scoped>
/* Tambahan gaya jika diperlukan */
</style>
