<script setup lang="ts">
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Pencil, Eye, Trash2, UserPlusIcon } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { BreadcrumbItem } from '@/types';
import { Inertia } from '@inertiajs/inertia';

interface Props {
    [key: string]: any;
    manajemens: Array<{
        NIK: string;
        nama: string;
        kecamatan: string;
        kelurahan: string;
    }>;
    auth: {
        user: {
            role: string;
        };
    };
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Manajemen User', href: '/manajemen' },
];

const form = useForm({});
const showModal = ref(false);
const selectedNIK = ref<string | null>(null);
const showModalBantuan = ref(false);
const deskripsi = ref('');
const isAdmin = computed(() => props.auth.user.role === 'admin');

function confirmDelete(NIK: string) {
    selectedNIK.value = NIK;
    showModal.value = true;
}

function deleteConfirmed() {
    if (selectedNIK.value) {
        form.delete(route('manajemen.destroy', selectedNIK.value), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                selectedNIK.value = null;
            },
            onError: () => {
                alert('Gagal menghapus data.');
            }
        });
    }
}

function submitBantuan() {
    if (!deskripsi.value.trim()) {
        alert('Deskripsi wajib diisi.');
        return;
    }
    Inertia.post('/bantuan/request', {
        deskripsi: deskripsi.value,
    }, {
        onSuccess: () => {
            alert('Permintaan bantuan berhasil dikirim');
            deskripsi.value = '';
            showModalBantuan.value = false;
        },
        onError: () => alert('Gagal mengirim permintaan bantuan'),
    });
}
</script>

<template>
    <Head title="Manajemen" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-4 p-4">
            <div class="flex justify-end">
                <Link
                    :href="route('manajemen.create')"
                    class="flex items-center gap-1 bg-[#071556] text-white text-sm px-3 py-1 rounded-md shadow hover:bg-[#1f1e5e]"
                >
                    <UserPlusIcon class="w-5 h-5" /> Tambah Data
                </Link>
            </div>

            <div class="overflow-x-auto border border-orange-100 rounded-lg shadow">
                <table class="min-w-full">
                    <thead class="bg-orange-500 text-white">
                        <tr>
                            <th class="px-4 py-3 border border-orange-400 text-center">No</th>
                            <th class="px-4 py-3 border border-orange-400 text-left">NIK</th>
                            <th class="px-4 py-3 border border-orange-400 text-left">Nama</th>
                            <th class="px-4 py-3 border border-orange-400 text-left">Kecamatan</th>
                            <th class="px-4 py-3 border border-orange-400 text-left">Kelurahan</th>
                            <th class="px-4 py-3 border border-orange-400 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in manajemens" :key="item.NIK" class="hover:bg-orange-50">
                            <td class="px-4 py-2 border border-orange-200 text-center">{{ index + 1 }}</td>
                            <td class="px-4 py-2 border border-orange-200">{{ item.NIK }}</td>
                            <td class="px-4 py-2 border border-orange-200">{{ item.nama }}</td>
                            <td class="px-4 py-2 border border-orange-200">{{ item.kecamatan }}</td>
                            <td class="px-4 py-2 border border-orange-200">{{ item.kelurahan }}</td>
                            <td class="px-4 py-2 border border-orange-200 text-center">
                                <div class="flex justify-center gap-2">
                                    <Link
                                        :href="route('manajemen.edit', item.NIK)"
                                        class="p-1 bg-yellow-500 text-white rounded hover:bg-yellow-600"
                                        title="Edit"
                                    >
                                        <Pencil class="w-4 h-4" />
                                    </Link>
                                    <Link
                                        :href="route('manajemen.show', item.NIK)"
                                        class="p-1 bg-blue-500 text-white rounded hover:bg-blue-600"
                                        title="Detail"
                                    >
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                    <button
                                        @click="confirmDelete(item.NIK)"
                                        class="p-1 bg-red-500 text-white rounded hover:bg-red-600"
                                        title="Hapus"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="manajemens.length === 0">
                            <td colspan="6" class="text-center py-4 text-gray-500">Tidak ada data.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tombol Minta Bantuan hanya untuk Admin -->
            <button
                v-if="isAdmin"
                @click="showModalBantuan = true"
                class="fixed bottom-6 right-6 bg-[#071556] hover:bg-purple-700 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg transition-transform duration-300 hover:scale-110"
                title="Minta Bantuan"
                aria-label="Tombol Minta Bantuan"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 3.866-3 7-8 7a8.96 8.96 0 01-4.743-1.365L3 19l1.365-5.257A7.974 7.974 0 013 12c0-3.866 3.582-7 8-7s8 3.134 8 7z" />
                </svg>
            </button>

            <!-- Modal Permintaan Bantuan -->
            <transition name="fade">
                <div v-if="showModalBantuan" class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4 relative text-center">
                        <button @click="showModalBantuan = false" class="absolute top-2 right-2 text-gray-600 hover:text-black text-xl">&times;</button>
                        <h2 class="text-xl font-semibold mb-4">Kirim Permintaan Bantuan</h2>
                        <form @submit.prevent="submitBantuan">
                            <textarea
                                v-model="deskripsi"
                                placeholder="Deskripsikan masalah"
                                required
                                class="border p-2 rounded w-full mb-4 resize-none h-28"
                            ></textarea>
                            <button
                                type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white font-semibold rounded px-4 py-2 w-full mb-3"
                            >
                                Kirim
                            </button>
                        </form>
                        <button @click="showModalBantuan = false" class="text-blue-700 underline">Batal</button>
                    </div>
                </div>
            </transition>

            <!-- Modal Konfirmasi Hapus -->
            <transition name="fade">
                <div v-if="showModal" class="fixed inset-0 z-50 flex items-start justify-center bg-gray-200/50">
                    <div class="bg-white border border-orange-500 rounded-xl shadow-lg p-4 w-full max-w-sm text-center mt-10">
                        <div class="flex justify-center mb-1">
                            <div class="bg-white rounded-full p-2 ">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M12 2a10 10 0 1 1 0 20 10 10 0 0 1 0-20z" />
                                </svg>
                            </div>
                        </div>
                        <h2 class="text-xl font-bold text-orange-600 mb-4">Konfirmasi Hapus</h2>
                        <p class="text-black text-sm mb-1">Apakah Anda yakin ingin menghapus data ini?</p>
                        <div class="flex justify-center gap-3">
                            <button @click="showModal = false" class="bg-gray-500 text-white text-sm px-4 py-1 rounded-sm hover:bg-gray-600">Batal</button>
                            <button @click="deleteConfirmed" class="bg-red-600 text-white text-sm px-4 py-1 rounded-sm hover:bg-red-700">Hapus</button>
                        </div>
                    </div>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
