<script lang="ts" setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import { ref, watch } from 'vue';
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia';

type Kecamatan = 'Ujung' | 'Bacukiki' | 'Bacukiki Barat' | 'Soreang';

const form = useForm({
  nik: '',
  nama: '',
  tanggal_lahir: '',
  jenis_kelamin: '',
  kecamatan: '' as Kecamatan | '',
  kelurahan: '',
  RT: '',
  RW: '',
  alamat: '',
  no_hp: '',
  agama :'',
  kategori: ''
});

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Tambah Data Penduduk', href: '/penduduk/create' },
];

const errors = ref<string[]>([]);
const kelurahanOptions = ref<string[]>([]);

const kelurahanMap: Record<Kecamatan, string[]> = {
  Bacukiki: ['Galung Maloang','Lemoe','Lompoe','Watang Bacukik'],
  "Bacukiki Barat" : ['Bumi Harapan', 'Cappa Galung','Kampung Baru','Lumpue','Sumpang Minangae','Tiro Sompe'],
  Soreang: ['Bukit Harapan','Bukit Indah','Kampung Pisang','Lakessi','Ujung Baru','Ujung Lare','Watang Soreang'],
  Ujung: ['Labukkang','Lapadde','Mallusetasi','Ujung Bulu','Ujung Sabbang']
};

const onKecamatanChange = () => {
  kelurahanOptions.value = form.kecamatan ? kelurahanMap[form.kecamatan as Kecamatan] : [];
};

// Pantau kecamatan secara otomatis jika user mengganti
watch(() => form.kecamatan, onKecamatanChange);

const submitForm = () => {
  form.post('/penduduk', {
    onSuccess: () => {
      const kategori = form.kategori.toLowerCase().replace(/\s+/g, '-');
      if (kategori && form.nik) {
        // Logika jenis kelamin pasangan
        const jenisKelaminPasangan = form.jenis_kelamin === 'Laki-laki' ? 'Perempuan' : 'Laki-laki';
        
        // Arahkan ke halaman sesuai kategori dan sertakan jenis_kelamin_pasangan di query
        Inertia.visit(`/${kategori}/create?nik=${form.nik}&jenis_kelamin_pasangan=${jenisKelaminPasangan}`);
      }
    },
    onError: () => {
      errors.value = Object.values(form.errors).flat();
    }
  });
};


const noHpWithoutCode = ref('');

// Update form.no_hp setiap kali user mengetik
watch(noHpWithoutCode, (val) => {
  form.no_hp = val ? `+62${val}` : '';
});

</script>

<template>
  <Head title="Data Penduduk" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 space-y-4">
          <div class="bg-[#071556] text-white text-lg font-semibold px-4 py-2 text-center rounded-t-lg">
      Tambah Data Penduduk
    </div>


      <div v-if="errors.length" class="bg-red-100 text-red-700 p-4 rounded mb-4 text-sm font-normal ">
        <ul class="list-disc list-inside">
          <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
        </ul>
      </div>

      <div class="bg-white shadow rounded p-4">
        <form @submit.prevent="submitForm">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kolom Kiri -->
            <div class="space-y-4">
              <div>
                <label class="block font-normal text-sm">Nama:</label>
                <input v-model="form.nama" type="text" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required />
              </div>

<div>
  <label class="block font-normal text-sm">NIK:</label>
  <input
    v-model="form.nik"
    type="text"
    inputmode="numeric"
    maxlength="16"
    required
    @input="form.nik = form.nik.replace(/\D/g, '')"
    class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition"
  />
  <p v-if="form.nik && form.nik.length < 16" class="text-red-500 text-xs mt-1">
    NIK harus terdiri dari 16 digit angka.
  </p>
</div>


              <div>
                <label class="block font-normal text-sm">Jenis Kelamin:</label>
                <select v-model="form.jenis_kelamin" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                  <option value="">-- Pilih --</option>
                  <option value="Laki-laki">Laki-laki</option>
                  <option value="Perempuan">Perempuan</option>
                </select>
              </div>

              <div>
                <label class="block font-normal text-sm">Tanggal Lahir:</label>
                <input v-model="form.tanggal_lahir" type="date" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required />
              </div>

              <div>
                <label class="block font-normal text-sm">Agama:</label>
                <select v-model="form.agama" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transitionl" required>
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
                <label class="block font-normal text-sm">Alamat:</label>
                <textarea v-model="form.alamat" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" rows="2" required></textarea>
              </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="space-y-4">
              <div>
                <label class="block font-normal text-sm">Kecamatan:</label>
                <select v-model="form.kecamatan" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transitionl" required>
                  <option value="">-- Pilih --</option>
                  <option value="Ujung">Ujung</option>
                  <option value="Bacukiki">Bacukiki</option>
                  <option value="Bacukiki Barat">Bacukiki Barat</option>
                  <option value="Soreang">Soreang</option>
                </select>
              </div>

              <div>
                <label class="block font-normal text-sm">Kelurahan:</label>
                <select v-model="form.kelurahan" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                  <option value="">-- Pilih Kelurahan --</option>
                  <option v-for="kelurahan in kelurahanOptions" :key="kelurahan" :value="kelurahan">
                    {{ kelurahan }}
                  </option>
                </select>
              </div>

              <div>
                <label class="block font-normal text-sm">RT:</label>
                <input v-model="form.RT" type="text" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transitionl" required />
              </div>

              <div>
                <label class="block font-normal text-sm">RW:</label>
                <input v-model="form.RW" type="text" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required />
              </div>

             <div>
                <label class="block font-normal text-sm">No Telepon:</label>
                <div class="flex items-center border border-orange-500 rounded ">
                  <span class="px-2 text-sm text-gray-700 bg-gray-100 border-r border-orange-500">+62</span>
                  <input
                    v-model="noHpWithoutCode"
                    type="text"
                    class="w-full px-3 py-1 text-sm font-normal rounded-r"
                    placeholder="81234567890"
                    required
                  />
                </div>
                <p v-if="noHpWithoutCode && !noHpWithoutCode.match(/^\d{9,12}$/)" class="text-red-600 text-xs mt-1">
                  Nomor harus 9–12 digit tanpa kode negara.
                </p>
              </div>

              <div>
                <label class="block font-normal text-sm">Kategori:</label>
                <select v-model="form.kategori" class="w-full border border-orange-300 rounded px-3 py-1 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                  <option value="">-- Pilih Kategori --</option>
                  <option value="Penduduk">Penduduk</option>
                  <option value="BADUTA">BADUTA</option>
                  <option value="BUMIL">BUMIL</option>
                  <option value="Pasca Persalinan">Pasca Persalinan</option>
                  <option value="CATIN">CATIN</option>
                </select>
              </div>
            </div>
          </div>

          <div class="mt-6 text-end">
            <button 
              type="submit" 
              class="bg-[#071556] text-white px-5 py-1 rounded-lg shadow hover:shadow-lg hover:bg-[#020c3b] transition duration-300 ease-in-out transform hover:-translate-y-0.5">
              Berikutnya
            </button>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>
