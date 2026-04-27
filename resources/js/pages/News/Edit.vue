<script setup>
import { reactive, ref } from 'vue';
import axios from 'axios';
import AppLayout from '@/layouts/AppLayout.vue';
import { Inertia } from '@inertiajs/inertia';

const props = defineProps({
  content: Object,
});

const options = [
  { label: 'Berita', value: 'berita' },
  { label: 'Video', value: 'video' },
  { label: 'Foto', value: 'foto' },
];

const selected = ref(props.content?.type || 'berita');

const form = reactive({
  title: props.content?.title || '',
  content: props.content?.content || '',
  description: props.content?.description || '',
  videoUrl: props.content?.videoUrl || '',
  caption: props.content?.caption || '',
  external_link: props.content?.external_link || '',
  image: null,
});

const fileInput = ref(null);
const isSubmitting = ref(false);

function resetFileInput() {
  if (fileInput.value) fileInput.value.value = null;
}

function onFileChange(e) {
  form.image = e.target.files[0];
}

function goBack() {
  Inertia.visit('/news');
}

async function handleSubmit() {
  if (isSubmitting.value) return;
  isSubmitting.value = true;

  const formData = new FormData();
  formData.append('type', selected.value);

  if (selected.value === 'berita') {
    formData.append('title', form.title);
    formData.append('content', form.content);
    if (form.image) formData.append('image', form.image);
    formData.append('external_link', form.external_link);
  } else if (selected.value === 'video') {
    formData.append('description', form.description);
    formData.append('videoUrl', form.videoUrl);
  } else if (selected.value === 'foto') {
    formData.append('caption', form.caption);
    if (form.image) formData.append('image', form.image);
  }

  try {
    await axios.post(`/news/${props.content.id}?_method=PUT`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    alert('Konten berhasil diperbarui!');
    goBack();
  } catch (error) {
    alert('Gagal memperbarui konten!');
    console.error(error);
  } finally {
    isSubmitting.value = false;
  }
}
const breadcrumbs = [
  { title: 'Edit Konten', href: '/news' },
];
</script>

<template>
    <Head title="Edit Konten" />
  <AppLayout :breadcrumbs="breadcrumbs">
  
    <div class="p-6 bg-white rounded shadow mx-4 md:mx-7 mt-7 max-w-4xl mx-auto">
      <h2 class="text-[#37347E] text-2xl font-bold mb-6">Edit Konten</h2>

      <div class="mb-6 flex gap-4">
        <button
          v-for="option in options"
          :key="option.value"
          @click="selected = option.value"
          :class="[
            'px-4 py-2 rounded font-semibold text-sm',
            selected === option.value ? 'bg-[#071556] text-white' : 'bg-gray-200 text-[#37347E]',
          ]"
          type="button"
        >
          {{ option.label }}
        </button>
      </div>

      <form @submit.prevent="handleSubmit" enctype="multipart/form-data" class="space-y-6">
        <!-- Form Berita -->
        <template v-if="selected === 'berita'">
          <div>
            <label class="block font-normal text-sm mb-1 text-[#37347E]">Judul Berita</label>
            <input
              v-model="form.title"
              type="text"
              class="w-full border border-orange-500 rounded px-3 py-2 text-sm font-normal"
              required
            />
          </div>

          <div>
            <label class="block font-normal text-sm mb-1 text-[#37347E]">Isi Berita</label>
            <textarea
              v-model="form.content"
              rows="5"
              class="w-full border border-orange-500 rounded px-3 py-2 text-sm font-normal"
              required
            ></textarea>
          </div>

          <div>
            <label class="block font-normal text-sm mb-1 text-[#37347E]">Link Berita Eksternal (opsional)</label>
            <input
              v-model="form.external_link"
              type="url"
              placeholder="https://"
              class="w-full border border-orange-500 rounded px-3 py-2 text-sm font-normal"
            />
          </div>

          <div v-if="props.content?.image_url">
            <p class="text-sm text-gray-500 mb-1">Gambar Saat Ini:</p>
            <img
              :src="props.content.image_url"
              alt="Gambar saat ini"
              class="w-48 rounded mb-2"
            />
          </div>

          <div>
            <label class="block font-normal text-sm mb-1 text-[#37347E]">Ganti Gambar (opsional)</label>
            <input
              type="file"
              accept="image/*"
              @change="onFileChange"
              ref="fileInput"
              class="block text-sm"
            />
          </div>
        </template>

        <!-- Form Video -->
        <template v-if="selected === 'video'">
          <div>
            <label class="block font-normal text-sm mb-1 text-[#37347E]">Deskripsi Video</label>
            <input
              v-model="form.description"
              type="text"
              class="w-full border border-orange-500 rounded px-3 py-2 text-sm font-normal"
              required
            />
          </div>

          <div>
            <label class="block font-normal text-sm mb-1 text-[#37347E]">URL Video (YouTube)</label>
            <input
              v-model="form.videoUrl"
              type="url"
              class="w-full border border-orange-500 rounded px-3 py-2 text-sm font-normal"
              required
            />
          </div>
        </template>

        <!-- Form Foto -->
        <template v-if="selected === 'foto'">
          <div>
            <label class="block font-normal text-sm mb-1 text-[#37347E]">Caption Foto</label>
            <input
              v-model="form.caption"
              type="text"
              class="w-full border border-orange-500 rounded px-3 py-2 text-sm font-normal"
              required
            />
          </div>

          <div v-if="props.content?.image_url">
            <p class="text-sm text-gray-500 mb-1">Foto Saat Ini:</p>
            <img
              :src="props.content.image_url"
              alt="Foto saat ini"
              class="w-48 rounded mb-2"
            />
          </div>

          <div>
            <label class="block font-normal text-sm mb-1 text-[#37347E]">Ganti Foto (opsional)</label>
            <input
              type="file"
              accept="image/*"
              @change="onFileChange"
              ref="fileInput"
              class="block text-sm"
            />
          </div>
        </template>

        <div class="flex justify-end gap-2">
          <button
            type="button"
            @click="goBack"
            class="bg-red-600 hover:bg-red-700 text-white text-sm font-normal px-4 py-1 rounded shadow"
          >
            Batal
          </button>
          <button
            type="submit"
            class="bg-green-500 text-white px-6 py-1 rounded hover:bg-green-600 transition text-sm"
            :disabled="isSubmitting"
          >
            {{ isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan' }}
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>
