<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps<{
  penduduk_nik: string;
  nama: string;
}>();

const showForm = ref(true);

const sumberAirOptions = [
  "Air kemasan", "Ledeng", "Sumur bor", "Sumur terlindungi", "Sumur tak terlindungi",
  "Mata air terlindungi", "Mata air tak terlindungi", "Air permukaan", "Air hujan", "Lainnya"
];

const kunjunganForm = ref({
  tanggal_kunjungan: '',
  berat_badan: '',
  tinggi_badan: '',
  menggunakan_alat_kontrasepsi: '',
  sumber_air_minum: '',
  asi_eksklusif: '',
  imunisasi_hepatitis_B: '',
  merokok_terpapar: '',
  mengisi_KKA: '',
  kehadiran_posyandu: '',
  penyuluhan_KIE: '',
  fasilitas_bantuan_sosial: '',
});

function submitKunjungan() {
  // --- LOGIKA PENGECEKAN MINUS ---
  const negativeFields: string[] = [];

  // Cek Berat Badan
  if (kunjunganForm.value.berat_badan && Number(kunjunganForm.value.berat_badan) < 0) {
    negativeFields.push('Berat Badan');
  }

  // Cek Tinggi Badan
  if (kunjunganForm.value.tinggi_badan && Number(kunjunganForm.value.tinggi_badan) < 0) {
    negativeFields.push('Tinggi Badan');
  }

  // Jika ada field yang minus, munculkan peringatan dan STOP
  if (negativeFields.length > 0) {
    alert('Nilai minus (negatif) tidak diperbolehkan pada:\n- ' + negativeFields.join('\n- '));
    return; // Berhenti disini, jangan kirim data
  }
  // ------------------------------

  router.post('/kunjungan', {
    penduduk_nik: props.penduduk_nik,
    nama: props.nama,
    ...kunjunganForm.value,
  }, {
    onSuccess: () => {
      router.visit(`/baduta/${props.penduduk_nik}`);
    },
    onError: (errors) => {
      console.error('Error submitting form:', errors);
      alert('Terjadi kesalahan saat menyimpan data. Periksa kembali inputan Anda.');
    }
  });
}

function cancelKunjungan() {
  router.visit(`/baduta/${props.penduduk_nik}`);
}
</script>

<template>
  <div class="text-sm">
      <h3 class="font-semibold text-center mb-2 mt-0">Form Pendampingan</h3>
      <div class="mb-6">
        <p><strong>NIK:</strong> {{ props.penduduk_nik }}</p>
        <p><strong>Nama Baduta:</strong> {{ props.nama }}</p>
      </div>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block mb-1">Tanggal Kunjungan</label>
          <input type="date" v-model="kunjunganForm.tanggal_kunjungan" class="w-full border-1 border-orange-500 px-2 py-1 rounded" />
        </div>
        
        <div>
          <label class="block mb-1">Berat Badan (kg)</label>
          <input 
            type="number" 
            v-model="kunjunganForm.berat_badan" 
            step="0.1" 
            min="0" 
            class="w-full border-1 border-orange-500 px-2 py-1 rounded" 
          />
        </div>

        <div>
          <label class="block mb-1">Tinggi Badan (cm)</label>
          <input 
            type="number" 
            v-model="kunjunganForm.tinggi_badan" 
            step="0.1" 
            min="0" 
            class="w-full border-1 border-orange-500 px-2 py-1 rounded" 
          />
        </div>

        <div>
          <label class="block mb-1">Menggunakan Alat Kontrasepsi</label>
          <select v-model="kunjunganForm.menggunakan_alat_kontrasepsi" class="w-full border-1 border-orange-500 px-2 py-1 rounded">
            <option value="" disabled>Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>
        <div>
          <label class="block mb-1">Sumber Air Minum</label>
          <select v-model="kunjunganForm.sumber_air_minum" class="w-full border-1 border-orange-500 px-2 py-1 rounded">
            <option value="" disabled>Pilih</option>
            <option v-for="option in sumberAirOptions" :key="option" :value="option">{{ option }}</option>
          </select>
        </div>
        <div>
          <label class="block mb-1">ASI Eksklusif</label>
          <select v-model="kunjunganForm.asi_eksklusif" class="w-full border-1 border-orange-500 px-2 py-1 rounded">
            <option value="" disabled>Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>
        <div>
          <label class="block mb-1">Imunisasi Hepatitis B</label>
          <select v-model="kunjunganForm.imunisasi_hepatitis_B" class="w-full border-1 border-orange-500 px-2 py-1 rounded">
            <option value="" disabled>Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>
        <div>
          <label class="block mb-1">Merokok Terpapar</label>
          <select v-model="kunjunganForm.merokok_terpapar" class="w-full border-1 border-orange-500 px-2 py-1 rounded">
            <option value="" disabled>Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>
        <div>
          <label class="block mb-1">Mengisi KKA</label>
          <select v-model="kunjunganForm.mengisi_KKA" class="w-full border-1 border-orange-500 px-2 py-1 rounded">
            <option value="" disabled>Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>
        <div>
          <label class="block mb-1">Kehadiran Posyandu</label>
          <select v-model="kunjunganForm.kehadiran_posyandu" class="w-full border-1 border-orange-500 px-2 py-1 rounded">
            <option value="" disabled>Pilih</option>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>
        <div>
          <label class="block mb-1">Penyuluhan KIE</label>
          <select v-model="kunjunganForm.penyuluhan_KIE" class="w-full border-1 border-orange-500 px-2 py-1 rounded">
            <option value="" disabled>Pilih</option>
            <option value="Ya, perorang">Ya, perorang</option>
            <option value="Ya, kelompok">Ya, kelompok</option>
            <option value="Tidak">Tidak</option>
          </select>
        </div>
        <div>
          <label class="block mb-1">Bantuan Sosial</label>
          <select v-model="kunjunganForm.fasilitas_bantuan_sosial" class="w-full border-1 border-orange-500 px-2 py-1 rounded">
            <option value="" disabled>Pilih</option>
            <option value="Ya, sedang di proses">Ya, sedang di proses</option>
            <option value="Ya, sudah mendapat bantuan sosial">Ya, sudah mendapat</option>
            <option value="Tidak, karena tidak memenuhi syarat">Tidak, tidak memenuhi syarat</option>
            <option value="Tidak, karena sudah menerima bantuan">Tidak, sudah menerima</option>
          </select>
        </div>
      </div>

    <div class="mt-4 flex justify-end space-x-2">
      <button @click="cancelKunjungan" class="px-4 py-1 bg-red-600 text-white rounded hover:bg-red-700">
        Batal
      </button>
      <button @click="submitKunjungan" class="px-4 py-1 bg-green-500 hover:bg-green-600 text-white rounded">
        Simpan Kunjungan
      </button>
    </div>
    </div>
</template>

<style scoped>
.border-orange-500 {
  border-color: orange;
}
.text-sm {
  font-size: 0.875rem; 
}
</style>