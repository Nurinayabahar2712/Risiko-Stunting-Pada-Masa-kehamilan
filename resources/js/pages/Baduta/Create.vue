<script lang="ts" setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, watch, onMounted, computed } from 'vue';
import { BreadcrumbItem } from '@/types';
import axios from 'axios';
import Modal from '@/components/Modal.vue';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/solid';


const penduduk_nik = ref<string>(new URLSearchParams(window.location.search).get('nik') || '');
const namaIbu = ref<string>('');
const tanggalLahirAnak = ref<string>('');




const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Tambah Data Baduta', href: '/baduta/create' },
];

type Kecamatan = 'Ujung' | 'Bacukiki' | 'Bacukiki Barat' | 'Soreang';

const sumberAirOptions = [
  "Air kemasan/Isi ulang", "Ledeng/PAM", "Sumur bor/Pompa", "Sumur terlindungi",
  "Sumur tak terlindungi", "Mata air terlindungi", "Mata air tak terlindungi",
  "Air permukaan (sungai/danau/waduk/kolam/irigasi)", "Air hujan", "Lainnya"
];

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

const onKecamatanChange = () => {
  const selected = formIbu.kecamatan;
  kelurahanOptions.value = selected && kelurahanMap[selected as Kecamatan]
    ? kelurahanMap[selected as Kecamatan]
    : [];
};



const form = useForm({
  penduduk_nik: penduduk_nik.value,
  penduduk_ibu_nik: '',
  jumlah_anak_kandung: 0,
  metode_kb:'',
  tanggal_lahir_anak_terakhir: '',
  menggunakan_alat_kontrasepsi: '',
  sumber_air_minum: '',
  fasilitas_BAB: '',
  berat_badan: null,
  tinggi_badan: null,
  urutan_anak: null,
  umur_kehamilan_saat_lahir: null,
  asi_eksklusif: '',
  imunisasi_hepatitis_B: '',
  meerokok_terpapar: '',
  mengisi_KKA: '',
  longitude: '',
  latitude: '',
  kehadiran_posyandu: '',
  penyuluhan_KIE: '',
  fasilitas_bantuan_sosial: '',
  stunting: '',
  imunisasi_bcg: '',
  imunisasi_polio_tetes_1: '',
  imunisasi_dpt_hb_hib_1: '',
  imunisasi_polio_tetes_2: '',
  imunisasi_rota_virus_1: '',
  imunisasi_pcv_1: '',
  imunisasi_dpt_hb_hib_2: '',
  imunisasi_polio_tetes_3: '',
  imunisasi_rota_virus_2: '',
  imunisasi_pcv_2: '',
  imunisasi_dpt_hb_hib_3: '',
  imunisasi_polio_tetes_4: '',
  imunisasi_rota_virus_3: '',
  imunisasi_polio_suntik_ipv_1: '',
  imunisasi_campak_rubella_mr: '',
  imunisasi_polio_suntik_ipv_2: '',
  imunisasi_pcv_3: '',
  mengisi_KKA_status: '',
  mengisi_KKA_detail: '',
  noasuh: '',
});

const showModal = ref(false);

const formIbu = useForm({
  nik: '',
  nama: '',
  tanggal_lahir: '',
  jenis_kelamin: 'Perempuan',
  agama:'',
  kecamatan: '',
  kelurahan: '',
  RT: '',
  RW: '',
  alamat: '',
  no_hp: '',
  kategori: 'penduduk'
});



const checkNIK = async () => {
  try {
    const response = await axios.post('/cek-nik', {
      nik: form.penduduk_ibu_nik
    });
    
    if (response.data.status === 'data ada') {
      namaIbu.value = response.data.nama;
    } else {
      namaIbu.value = '';
      alert("Data tidak ada");
    }
  } catch (error: unknown) {
    namaIbu.value = '';
    if (axios.isAxiosError(error)) {
      alert("Terjadi kesalahan: " + error.message);
    } else {
      alert("Terjadi kesalahan tidak diketahui");
    }
  }
};

const submitPendudukBaru = () => {
  formIbu.post('/penduduk', {
    preserveScroll: true,
    preserveState: true,
    onSuccess: () => {
      form.penduduk_ibu_nik = formIbu.nik;
      namaIbu.value = formIbu.nama;
      showModal.value = false;
      step.value = 2;
    },
    onError: () => {
      console.log(formIbu.errors);
    }
  });
};

const step = ref(1);
const errors = ref<string[]>([]);

onMounted(() => {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        form.latitude = position.coords.latitude.toString();
        form.longitude = position.coords.longitude.toString();
      },
      (error) => {
        console.error('Gagal mengambil lokasi:', error);
      }
    );
  } else {
    console.warn('Geolocation tidak didukung browser ini.');
  }
  fetchTanggalLahirAnak();
});

const usiaHari = ref<number | null>(null);
watch(tanggalLahirAnak, (tgl) => {
  if (!tgl) {
    usiaHari.value = null;
    return;
  }
  const tglLahir = new Date(tgl);
  const sekarang = new Date();
  const diff = sekarang.getTime() - tglLahir.getTime();
  usiaHari.value = Math.floor(diff / (1000 * 60 * 60 * 24));
});

const goToFormPendudukBaru = () => {
  showModal.value = true;
};

const goToNextStep = () => {
  if (step.value === 1 && (!form.penduduk_ibu_nik || !namaIbu.value)) {
    alert('Silakan isi dan cek NIK Ibu terlebih dahulu.');
    return;
  }
  step.value++;
};

const submitForm = () => {
  errors.value = [];

  if (!form.latitude || !form.longitude) {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          form.latitude = position.coords.latitude.toString();
          form.longitude = position.coords.longitude.toString();

          form.post('/baduta', {
            onSuccess: () => {
              window.location.href = '/penduduk';
            },
            onError: () => {
              errors.value = Object.values(form.errors).flat();
            },
          });
        },
        (error) => {
          alert('Gagal mengambil lokasi: ' + error.message);
        }
      );
    } else {
      alert('Geolocation tidak didukung browser ini.');
    }
    return;
  }

  form.post('/baduta', {
    onSuccess: () => {
      window.location.href = '/penduduk';
    },
    onError: () => {
      errors.value = Object.values(form.errors).flat();
    },
  });
};

const noHpWithoutCode = ref('');
watch(noHpWithoutCode, (val) => {
  formIbu.no_hp = val ? `+62${val}` : '';
});

const noasuh = ref('');
watch(noasuh, (val) => {
  let cleaned = val.replace(/\D/g, '');
  if (cleaned.startsWith('0')) {
    cleaned = cleaned.replace(/^0+/, '');
  }
  form.noasuh = cleaned ? `+62${cleaned}` : '';
});


const usiaBulan = computed(() => {
  if (usiaHari.value === null) return null;
  return Math.floor(usiaHari.value / 30);
});

const fetchTanggalLahirAnak = async () => {
  if (!penduduk_nik.value) {
    tanggalLahirAnak.value = '';
    return;
  }
  try {
    // request ke route web.php biasa, endpoint misal /penduduk/{nik}/data
    const response = await axios.get(`/penduduk/${penduduk_nik.value}/data`);
    if (response.data && response.data.tanggal_lahir) {
      tanggalLahirAnak.value = response.data.tanggal_lahir;
    } else {
      tanggalLahirAnak.value = '';
    }
  } catch (error) {
    tanggalLahirAnak.value = '';
    console.error('Gagal ambil tanggal lahir anak:', error);
  }
};


</script>

<template>
  <Head title="Penduduk TPK" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6">
      <div class="bg-white shadow rounded p-4 relative">
        <div v-if="errors.length" class="alert alert-danger">
          <ul>
            <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
          </ul>
        </div>

        <form @submit.prevent="submitForm">

          <div v-if="step === 1" class="mb-6 max-w-md">
            <label for="nikIbu" class="block text-sm">NIK Ibu :</label>
              <input
                id="nikIbu"
                v-model="form.penduduk_ibu_nik"
                @input="form.penduduk_ibu_nik = form.penduduk_ibu_nik.replace(/\D/g, '')"
                type="text"
                maxlength="16"
                inputmode="numeric"
                pattern="\d*"
                placeholder="Masukkan NIK Ibu"
                class="w-full border border-orange-500 rounded px-3 py-1 outline-none focus:ring-2 focus:ring-orange-400"
              />
            <div class="flex gap-3 mt-4">
              <button
                type="button"
                @click="checkNIK"
                class="flex items-center gap-2 px-4 py-1 bg-orange-500 text-white text-sm font-normal rounded-lg shadow-md"
              >
                <MagnifyingGlassIcon class="w-5 h-5" />
                Cek Data Ibu
              </button>

              <button
                type="button"
                @click="goToFormPendudukBaru"
                class="flex items-center gap-2 px-4 py-1 bg-green-600 text-white text-sm font-normal rounded-lg shadow-md"
              >
                <PlusIcon class="w-5 h-5" />
                Tambah Data Baru
              </button>
            </div>

            <div class="flex justify-between mt-4">
              <p v-if="namaIbu" class="mt-4 text-gray-700">
                <strong>Nama Ibu:</strong> {{ namaIbu }}
              </p>
            </div>
          </div>

          <div v-if="step === 1">
            <button type="button" @click="goToNextStep" class="flex items-center gap-2 px-4 py-1 bg-[#071556] text-white text-sm font-normal rounded-lg shadow-md">
              Berikutnya
            </button>
          </div>

          <div v-if="step === 2">
            <div class="bg-[#37347E] py-1.5 px-2 rounded mb-4">
              <h2 class="text-center text-lg font-semibold text-white">Form Ibu Baduta</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="tanggal_lahir_anak_terakhir" class="block text-sm font-medium text-black">Tanggal Lahir Anak Terakhir:</label>
                <input
                  v-model="form.tanggal_lahir_anak_terakhir"
                  id="tanggal_lahir_anak_terakhir"
                  type="date"
                  class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500"
                  required
                />
              </div>

              <div>
                <label class="form-label font-normal text-sm">Penggunaan Kontrasepsi Saat Ini?</label>
                <select v-model="form.menggunakan_alat_kontrasepsi" class="form-select w-full border border-orange-300 rounded p-2 py-1 text-sm" required>
                  <option value="" disabled>Pilih</option>
                  <option value="Ya">Ya</option>
                  <option value="Tidak">Tidak</option>
                </select>
              </div>

              <div v-if="form.menggunakan_alat_kontrasepsi === 'Ya'" class="mt-4 ml-4">
                <label class="form-label font-normal text-sm mb-1">Metode KB (pilih salah satu):</label>
                <div class="grid grid-cols-2 gap-2">
                  <div><input type="radio" id="mow" value="MOW" v-model="form.metode_kb" /><label for="mow" class="ml-2">MOW</label></div>
                  <div><input type="radio" id="mop" value="MOP" v-model="form.metode_kb" /><label for="mop" class="ml-2">MOP</label></div>
                  <div><input type="radio" id="iud_akdr" value="IUD/AKDR" v-model="form.metode_kb" /><label for="iud_akdr" class="ml-2">IUD/AKDR</label></div>
                  <div><input type="radio" id="implan" value="Implan/Susuk KB" v-model="form.metode_kb" /><label for="implan" class="ml-2">Implan/Susuk KB</label></div>
                  <div><input type="radio" id="suntik" value="Suntik KB" v-model="form.metode_kb" /><label for="suntik" class="ml-2">Suntik KB</label></div>
                  <div><input type="radio" id="pil" value="Pil KB" v-model="form.metode_kb" /><label for="pil" class="ml-2">Pil KB</label></div>
                  <div><input type="radio" id="kondom" value="Kondom" v-model="form.metode_kb" /><label for="kondom" class="ml-2">Kondom</label></div>
                  <div><input type="radio" id="mal" value="MAL (Metode Amenore Laktasi)" v-model="form.metode_kb" /><label for="mal" class="ml-2">MAL (Metode Amenore Laktasi)</label></div>
                  <div><input type="radio" id="alamiah" value="Alamiah" v-model="form.metode_kb" /><label for="alamiah" class="ml-2">Alamiah</label></div>
                </div>
              </div>

              <div>
                <label for="sumber_air_minum" class="block text-sm font-medium text-black">Sumber Air Minum Utama:</label>
                <select v-model="form.sumber_air_minum" id="sumber_air_minum" class="mt-1 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                  <option value="" disabled>Pilih</option>
                  <option v-for="option in sumberAirOptions" :key="option" :value="option">{{ option }}</option>
                </select>
              </div>

              <div>
                <label for="fasilitas_BAB" class="block text-sm font-medium text-gray-700">Fasilitas Buang Air Besar:</label>
                <select v-model="form.fasilitas_BAB" id="fasilitas_BAB" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                  <option value="" disabled>Pilih</option>
                  <option v-for="option in fasilitasBABOptions" :key="option" :value="option">{{ option }}</option>
                </select>
              </div>

              <div>
                <label for="jumlah_anak_kandung" class="block text-sm font-medium text-gray-700">Jumlah Anak Kandung:</label>
                <input v-model.number="form.jumlah_anak_kandung" id="jumlah_anak_kandung" type="number" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
              </div>

              <div>
                <label for="urutan_anak" class="block text-sm font-medium text-gray-700">Urutan Anak:</label>
                <input v-model.number="form.urutan_anak" id="urutan_anak" type="number" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
              </div>

              <div>
                <label for="umur_kehamilan_saat_lahir" class="block text-sm font-medium text-gray-700">Umur Kehamilan Saat Lahir (minggu):</label>
                <input v-model.number="form.umur_kehamilan_saat_lahir" id="umur_kehamilan_saat_lahir" type="number" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg focus:ring-orange-500 focus:border-orange-500" required />
              </div>
            </div>

            <div class="flex justify-between mt-6">
              <button type="button" @click="step--" class="px-6 py-1 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 w-32">Kembali</button>
              <button type="button" @click="step++" class="px-6 py-1 text-sm font-medium text-white bg-[#37347E] rounded-lg w-32">Berikutnya</button>
            </div>
          </div>

          <div v-if="step === 3">
            <div class="bg-[#37347E] py-1.5 px-2 rounded mb-4"><h2 class="text-center text-lg font-semibold text-white">Form Baduta</h2></div>

            <div v-if="usiaHari !== null && usiaHari >= 0 && usiaHari <= 28">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <div class="mb-1"><label for="panjang_lahir" class="block text-sm font-medium text-gray-700">Panjang Badan Lahir (cm):</label><input v-model.number="form.tinggi_badan" id="panjang_lahir" type="number" step="0.1" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg" required /></div>
                <div class="mb-1"><label for="berat_lahir" class="block text-sm font-medium text-gray-700">Berat Badan Lahir (kg):</label><input v-model.number="form.berat_badan" id="berat_lahir" type="number" step="0.01" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg" required /></div>
              </div>
              <div class="mb-1"><label class="block text-sm font-medium text-gray-700">ASI Eksklusif:</label><select v-model="form.asi_eksklusif" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>
              <div class="mb-1"><label class="block text-sm font-medium text-gray-700">Imunisasi Hepatitis B (HBD):</label><select v-model="form.imunisasi_hepatitis_B" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>
              <div class="mb-1"><label class="block text-sm font-medium text-gray-700">Terpapar Rokok:</label><select v-model="form.meerokok_terpapar" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>
            </div>

            <div v-else-if="usiaHari !== null && usiaHari >= 29 && usiaHari <= 730">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <div class="mb-1"><label for="berat_badan" class="block text-sm font-medium text-gray-700">Berat Baduta (kg):</label><input v-model.number="form.berat_badan" id="berat_badan" type="number" step="0.01" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg" required /></div>
                <div class="mb-1"><label for="tinggi_badan" class="block text-sm font-medium text-gray-700">Panjang Baduta (cm):</label><input v-model.number="form.tinggi_badan" id="tinggi_badan" type="number" step="0.1" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg" required /></div>
                <div class="mb-1"><label class="block text-sm font-medium text-gray-700">ASI Eksklusif:</label><select v-model="form.asi_eksklusif" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>
                <div class="mb-1"><label class="block text-sm font-medium text-gray-700">Terpapar Rokok:</label><select v-model="form.meerokok_terpapar" class="mt-0 block w-full px-4 py-1 border border-orange-500 rounded-lg" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              </div>

              <h3 class="mt-4 font-semibold">Imunisasi Rutin</h3>

              <div class="mb-1"><label>0 bulan - Hepatitis B (HBD):</label><select v-model="form.imunisasi_hepatitis_B" :disabled="usiaBulan === null || usiaBulan < 0" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>1 bulan - Imunisasi BCG:</label><select v-model="form.imunisasi_bcg" :disabled="usiaBulan === null || usiaBulan < 1" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>1 bulan - Polio tetes 1:</label><select v-model="form.imunisasi_polio_tetes_1" :disabled="usiaBulan === null || usiaBulan < 1" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>2 bulan - DPT-HB_HiB 1:</label><select v-model="form.imunisasi_dpt_hb_hib_1" :disabled="usiaBulan === null || usiaBulan < 2" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>2 bulan - Polio tetes 2:</label><select v-model="form.imunisasi_polio_tetes_2" :disabled="usiaBulan === null || usiaBulan < 2" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>2 bulan - Rota virus 1:</label><select v-model="form.imunisasi_rota_virus_1" :disabled="usiaBulan === null || usiaBulan < 2" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>2 bulan - PCV 1:</label><select v-model="form.imunisasi_pcv_1" :disabled="usiaBulan === null || usiaBulan < 2" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>3 bulan - DPT-HB_HiB 2:</label><select v-model="form.imunisasi_dpt_hb_hib_2" :disabled="usiaBulan === null || usiaBulan < 3" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>3 bulan - Polio tetes 3:</label><select v-model="form.imunisasi_polio_tetes_3" :disabled="usiaBulan === null || usiaBulan < 3" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>3 bulan - Rota virus 2:</label><select v-model="form.imunisasi_rota_virus_2" :disabled="usiaBulan === null || usiaBulan < 3" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>3 bulan - PCV 2:</label><select v-model="form.imunisasi_pcv_2" :disabled="usiaBulan === null || usiaBulan < 3" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>4 bulan - DPT-HB_HiB 3:</label><select v-model="form.imunisasi_dpt_hb_hib_3" :disabled="usiaBulan === null || usiaBulan < 4" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>4 bulan - Polio tetes 4:</label><select v-model="form.imunisasi_polio_tetes_4" :disabled="usiaBulan === null || usiaBulan < 4" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>4 bulan - Rota virus 3:</label><select v-model="form.imunisasi_rota_virus_3" :disabled="usiaBulan === null || usiaBulan < 4" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>4 bulan - Polio suntik (IPV) 1:</label><select v-model="form.imunisasi_polio_suntik_ipv_1" :disabled="usiaBulan === null || usiaBulan < 4" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>9 bulan - imunisasi campak-rubella (MR):</label><select v-model="form.imunisasi_campak_rubella_mr" :disabled="usiaBulan === null || usiaBulan < 9" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>9 bulan - imunisasi Polio suntik (IPV) 2:</label><select v-model="form.imunisasi_polio_suntik_ipv_2" :disabled="usiaBulan === null || usiaBulan < 9" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

              <div class="mb-1"><label>12 bulan - imunisasi PCV 3:</label><select v-model="form.imunisasi_pcv_3" :disabled="usiaBulan === null || usiaBulan < 12" class="w-full border border-orange-500 rounded-lg px-2 py-1" required><option value="" disabled>Pilih</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select></div>

             <h3 class="mt-4 font-semibold">Pengisian Kartu Kembang Anak (KKA)</h3>
<div>
  <label class="block mb-1 font-medium">Mengisi KKA?</label>
  <select v-model="form.mengisi_KKA_status" name="mengisi_KKA_status" required>
  <option value="" disabled>Pilih</option>
  <option value="Ya">Ya</option>
  <option value="Tidak">Tidak</option>
</select>
</div>

<div v-if="form.mengisi_KKA_status === 'Ya'">
  <select v-model="form.mengisi_KKA_detail" name="mengisi_KKA_detail">
    <option value="" disabled>Pilih detail</option>
    <option value="sesuai">Perkembangan anak sesuai usia</option>
    <option value="tidak_sesuai">Perkembangan anak tidak sesuai usia</option>
  </select>
</div>


            </div>

            <div v-else>
              <p>Silakan masukkan tanggal lahir anak terakhir terlebih dahulu untuk melihat form.</p>
            </div>

            <div class="flex justify-between mt-6">
              <button type="button" @click="step--" class="px-6 py-1 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 w-32">Kembali</button>
              <button type="button" @click="step++" class="px-6 py-1 text-sm font-medium text-white bg-[#37347E] rounded-lg w-32">Berikutnya</button>
            </div>
          </div>

          <div v-if="step === 4">
            <div class="bg-[#37347E] py-1.5 px-2 rounded mb-4"><h2 class="text-center text-lg font-semibold text-white">Data Pendampingan Bulanan</h2></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="kehadiran_posyandu" class="block text-sm font-medium text-gray-700 mb-1">Kehadiran Posyandu?</label>
                <select v-model="form.kehadiran_posyandu" id="kehadiran_posyandu" class="w-full border border-orange-500 rounded-md px-3 py-1 text-sm focus:border-orange-500 focus:ring-orange-500">
                  <option disabled value="">Pilih</option>
                  <option value="Ya">Ya</option>
                  <option value="Tidak">Tidak</option>
                </select>
              </div>

              <div>
                <label for="penyuluhan_KIE" class="block text-sm font-medium text-gray-700 mb-1">Penyuluhan/KIE:</label>
                <select v-model="form.penyuluhan_KIE" id="penyuluhan_KIE" class="w-full border border-orange-500 rounded-md px-3 py-1 text-sm focus:border-orange-500 focus:ring-orange-500">
                  <option disabled value="">Pilih</option>
                  <option value="Ya, perorang">Ya, perorang</option>
                  <option value="Ya, kelompok">Ya, kelompok</option>
                  <option value="Tidak">Tidak</option>
                </select>
              </div>

              <div>
                <label for="fasilitas_bantuan_sosial" class="block text-sm font-medium text-gray-700 mb-1">Bantuan Sosial:</label>
                <select v-model="form.fasilitas_bantuan_sosial" id="fasilitas_bantuan_sosial" class="w-full border border-orange-500 rounded-md px-3 py-1 text-sm focus:border-orange-500 focus:ring-orange-500">
                  <option disabled value="">Pilih</option>
                  <option value="Ya, sedang di proses">Ya, sedang di proses</option>
                  <option value="Ya, sudah mendapat bantuan sosial">Ya, sudah mendapat</option>
                  <option value="Tidak, karena tidak memenuhi syarat">Tidak, tidak memenuhi syarat</option>
                  <option value="Tidak, karena sudah menerima bantuan">Tidak, sudah menerima</option>
                </select>
              </div>

  <div>
    <label class="block font-normal text-sm">No. WhatsApp Orang Tua Asuh:</label>
    <div class="flex items-center border border-orange-500 rounded">
      <span class="px-2 text-sm text-gray-700 bg-gray-100 border-r border-orange-500">+62</span>
      <input
        v-model="noasuh"
        type="text"
        class="w-full px-3 py-1 text-sm font-normal rounded-r"
        placeholder="81234567890"
        required
      />
    </div>
<p v-if="noasuh && !noasuh.match(/^\d{9,12}$/)" class="text-red-600 text-xs mt-1">
  Nomor Belum lengkap
</p>
  </div>
              
            </div>

            <div class="flex justify-between mt-6">
              <button type="button" @click="step--" class="px-6 py-1 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 w-32">Kembali</button>
              <button type="submit" class="px-6 py-1 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 w-32 whitespace-nowrap">Simpan Data</button>
            </div>
          </div>
        </form>
      </div>

      <Modal v-model:show="showModal">
  <template #header>
    <div class="bg-amber-700 text-white px-4 py-2 rounded-t">
      <strong>Tambah Data Ibu</strong>
    </div>
  </template>

  <div class="mt-4 mb-4 px-4 sm:px-6">
    <div class="max-h-[80vh] overflow-y-auto md:overflow-y-visible pr-2">
      <form @submit.prevent="submitPendudukBaru" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="form-label text-sm font-normal">NIK:</label>
            <input
              v-model="formIbu.nik"
              type="text"
              maxlength="16"
              required
              @input="formIbu.nik = formIbu.nik.replace(/\D/g, '')"
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>

          <div>
            <label class="form-label text-sm font-normal">Nama Ibu:</label>
            <input
              v-model="formIbu.nama"
              type="text"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>

          <div>
            <label class="form-label text-sm font-normal">Tanggal Lahir:</label>
            <input
              v-model="formIbu.tanggal_lahir"
              type="date"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>

          <div>
            <label class="block font-normal text-sm">Agama:</label>
            <select
              v-model="formIbu.agama"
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
            <input type="hidden" v-model="formIbu.jenis_kelamin" />
            <span class="text-sm font-normal">Perempuan</span>
          </div>

          <div>
            <label class="form-label text-sm font-normal">Kecamatan:</label>
            <select
              v-model="formIbu.kecamatan"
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
              v-model="formIbu.kelurahan"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            >
              <option value="">-- Pilih Kelurahan --</option>
              <option v-for="kelurahan in kelurahanOptions" :key="kelurahan" :value="kelurahan">{{ kelurahan }}</option>
            </select>
          </div>

          <div>
            <label class="form-label text-sm font-normal">RT:</label>
            <input
              v-model="formIbu.RT"
              type="text"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>

          <div>
            <label class="form-label text-sm font-normal">RW:</label>
            <input
              v-model="formIbu.RW"
              type="text"
              required
              class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
            />
          </div>
        </div>

        <div>
          <label class="form-label text-sm font-normal">Alamat:</label>
          <textarea
            v-model="formIbu.alamat"
            rows="3"
            required
            class="form-control py-1 px-2 border border-orange-300 rounded text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 w-full"
          ></textarea>
        </div>

        <div>
          <label class="block font-normal text-sm">No Telepon:</label>
          <div class="flex items-center border border-orange-500 rounded">
            <span class="px-2 text-sm text-gray-700 bg-gray-100 border-r border-orange-500">+62</span>
            <input
              v-model="noHpWithoutCode"
              type="text"
              placeholder="81234567890"
              required
              class="w-full px-3 py-1 text-sm font-normal rounded-r focus:outline-none focus:ring-2 focus:ring-orange-400"
            />
          </div>
          <p v-if="noHpWithoutCode && !noHpWithoutCode.match(/^\d{9,12}$/)" class="text-red-600 text-xs mt-1">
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
  font-size: 0.875rem;
}

button {
  margin-right: 10px;
  margin-top: 15px;
}

.alert {
  color: #d9534f;
}

.modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  display: flex;
  justify-content: center;
  align-items: center;
}

.modal-content {
  background: white;
  padding: 20px;
  border-radius: 8px;
  width: 90%;
  max-width: 500px;
}

* {
  font-weight: normal !important;
  font-size: 0.875rem !important;
}
</style>
