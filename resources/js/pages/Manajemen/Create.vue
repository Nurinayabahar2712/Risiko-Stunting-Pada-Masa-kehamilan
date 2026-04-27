<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router, useForm,usePage } from '@inertiajs/vue3';
import { type BreadcrumbItem } from '@/types';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { computed, ref, watch } from 'vue';

const onlyNumbers = (event: Event) => {
  const input = event.target as HTMLInputElement;
  // Ganti semua karakter non-angka dengan string kosong
  input.value = input.value.replace(/\D/g, ''); 
  // Update nilai form agar sesuai dengan tampilan input
  form.NIK = input.value;
};

const page = usePage();
const user = computed(() => page.props.auth.user);
// Form data, tambahkan field role
const form = useForm({
  NIK: '',
  nama: '',
  kecamatan: '' as 'Ujung' | 'Bacukiki' | 'Bacukiki Barat' | 'Soreang',
  kelurahan: '',
  email: '',
  password: '',
  password_confirmation: '',
  role: user.value?.role === 'superadmin' ? '' : 'TPK',
});

// Breadcrumbs
const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Manajemen', href: route('manajemen.index') },
  { title: 'Tambah Data', href: route('manajemen.create') }
];

// Kecamatan dan Kelurahan
type Kecamatan = 'Ujung' | 'Bacukiki' | 'Bacukiki Barat' | 'Soreang';

const kecamatanOptions = [
  { id: 'Ujung', name: 'Ujung' },
  { id: 'Bacukiki', name: 'Bacukiki' },
  { id: 'Bacukiki Barat', name: 'Bacukiki Barat' },
  { id: 'Soreang', name: 'Soreang' }
];

const kelurahanMap: Record<Kecamatan, string[]> = {
  Ujung: ['Labukkang', 'Lapadde', 'Mallusetasi', 'Ujung Bulu', 'Ujung Sabbang'],
  Bacukiki: ['Galung Maloang', 'Lemoe', 'Lompoe', 'Watang bacukiki'],
  'Bacukiki Barat': ['Bumi Harapan', 'Cappa galung', 'Kampung Baru', 'Lumpue', 'Sumpang Minangae', 'Tiro Sompe'],
  Soreang: ['Bukit Harapan', 'Bukit Indah', 'Kampung Pisang', 'Lakessi', 'Ujung Baru', 'Ujung Lare', 'attang Soreang']
};

// Kelurahan terfilter berdasarkan kecamatan
const filteredKelurahan = computed(() => {
  return form.kecamatan ? kelurahanMap[form.kecamatan as Kecamatan] : [];
});

// Reset kelurahan ketika kecamatan berubah
watch(() => form.kecamatan, () => {
  form.kelurahan = '';
});

// Submit form
const submit = () => {
  form.post(route('manajemen.store'), {
    preserveScroll: true,
    onSuccess: () => {
      form.reset();
      console.log('Data berhasil disimpan');
      router.visit(route('manajemen.index'));
    },
    onError: (errors) => {
      console.error('Submission error:', errors);
      alert("Ada Kesalahan dalam Pengisian Akun!");
    }
  });
};
</script>

<template>
  <Head title="Tambah Data Manajemen User" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex flex-col gap-6 p-4">
      <div class="bg-white rounded-lg shadow p-6">
        <form @submit.prevent="submit">
          <div class="grid grid-cols-2 md:grid-cols-2 gap-6">
            <!-- NIK -->
            <div>
              <Label class="mb-2 block">NIK</Label>
              <Input
                v-model="form.NIK"
                type="text" 
                inputmode="numeric" 
                placeholder="Masukkan NIK (16 digit)"
                maxlength="16"
                class="border border-orange-500 focus:ring-2 focus:ring-orange-500"
                @input="onlyNumbers"
              />
              <InputError :message="form.errors.NIK" class="mt-1" />
            </div>

            <!-- Nama -->
            <div>
              <Label class="mb-2 block">Nama</Label>
              <Input
                v-model="form.nama"
                type="text"
                placeholder="Masukkan nama"
                class="border border-orange-500 focus:ring-2 focus:ring-orange-500"
              />
              <InputError :message="form.errors.nama" class="mt-1" />
            </div>

            <!-- Kecamatan -->
            <div>
              <Label class="mb-2 block">Kecamatan</Label>
              <select
                v-model="form.kecamatan"
                class="w-full px-3 py-1 border border-orange-500 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500"
              >
                <option value="">Pilih Kecamatan</option>
                <option v-for="kecamatan in kecamatanOptions" :key="kecamatan.id" :value="kecamatan.id">
                  {{ kecamatan.name }}
                </option>
              </select>
              <InputError :message="form.errors.kecamatan" class="mt-1" />
            </div>

            <!-- Kelurahan -->
            <div>
              <Label class="mb-2 block">Kelurahan</Label>
              <select
                v-model="form.kelurahan"
                class="w-full px-3 py-1 border border-orange-500 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500"
                :disabled="!form.kecamatan"
              >
                <option value="">Pilih Kelurahan</option>
                <option v-for="kelurahan in filteredKelurahan" :key="kelurahan" :value="kelurahan">
                  {{ kelurahan }}
                </option>
              </select>
              <InputError :message="form.errors.kelurahan" class="mt-1" />
            </div>

            <!-- Email -->
            <div>
              <Label class="mb-2 block">Email</Label>
              <Input
                v-model="form.email"
                type="email"
                placeholder="Masukkan email"
                class="border border-orange-500 focus:ring-2 focus:ring-orange-500"
              />
              <InputError :message="form.errors.email" class="mt-1" />
            </div>

            <!-- Password -->
            <div>
              <Label class="mb-2 block">Password</Label>
              <Input
                v-model="form.password"
                type="password"
                placeholder="Masukkan password"
                class="border border-orange-500 focus:ring-2 focus:ring-orange-500"
              />
              <InputError :message="form.errors.password" class="mt-1" />
            </div>

            <!-- Konfirmasi Password -->
            <div>
              <Label class="mb-2 block">Konfirmasi Password</Label>
              <Input
                v-model="form.password_confirmation"
                type="password"
                placeholder="Konfirmasi password"
                class="border border-orange-500 focus:ring-2 focus:ring-orange-500"
              />
              <InputError :message="form.errors.password_confirmation" class="mt-1" />
            </div>

<!-- Role -->
<div v-if="user?.role === 'superadmin'">
  <Label class="mb-2 block">Role</Label>
  <select
    v-model="form.role"
    class="w-full px-3 py-1 border border-orange-500 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500"
  >
    <option value="">Pilih Role</option>
    <option value="admin">Admin</option>
    <option value="TPK">TPK</option>
  </select>
  <InputError :message="form.errors.role" class="mt-1" />
</div>

<!-- Jika bukan superadmin, sembunyikan tapi tetap kirim -->
<input v-else type="hidden" v-model="form.role" />


            <!-- Tombol Aksi -->
            <div class="md:col-span-2 flex flex-col sm:flex-row sm:justify-end gap-3 pt-4">
              <Link
                :href="route('manajemen.index')"
                class="w-full sm:w-auto text-center px-4 py-1 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition-colors"
              >
                Batal
              </Link>
              <Button
                type="submit"
                :disabled="form.processing"
                class="w-full sm:w-auto bg-green-500 text-white px-6 py-1 rounded hover:bg-green-600 transition text-sm"
              >
                <span v-if="form.processing">Menyimpan...</span>
                <span v-else>Simpan Data</span>
              </Button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>