    <script setup lang="ts">
    import { type BreadcrumbItem } from '@/types';


    const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Beranda',
        href: '/Angka',
    },
    ];

    const props = defineProps<{
    totalPerKategori: number;
    totalStunting: number;
    totalPerkembangan: number;
    persentasebaduta : number;
    persentasebumil : number;
    rankingStunting: Array<{ kecamatan: string, jumlah: number }>;
    }>();
    </script>
    <template>
        <div class="mt-4">
        <div class="text-center text-white text-lg font-semibold bg-[#071556] px-4 py-2 rounded-t-xl">
            DPPKB DALAM ANGKA
        </div>
        <div class="flex h-full flex-1 flex-col gap-4 rounded-b-xl p-4 border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-sidebar">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <!-- Total Penduduk -->
            <div class="relative aspect-video overflow-hidden rounded-xl bg-blue-500 shadow-md text-white p-4">
                <div class="text-4xl font-bold mt-4 mr-5">{{ props.totalPerKategori }}<span class="text-4xl align-top"> orang</span></div>
                <div class="text-sm font-medium mt-2 mr-5">Total Penduduk</div>
                <Users class="absolute right-2 top-4 w-25 h-25 opacity-20" />
            </div>

            <!-- Total Stunting -->
            <div class="relative aspect-video overflow-hidden rounded-xl bg-green-600 shadow-md text-white p-4">
                <div class="text-4xl font-bold mt-4 mr-5">{{ props.totalStunting }}<span class="text-4xl align-top"> orang</span></div>
                <div class="text-sm font-medium mt-2 mr-5">Total Stunting</div>
                <ActivitySquare class="absolute right-2 top-4 w-25 h-25 opacity-20" />
            </div>

            <!-- Perkembangan Baduta -->
            <div class="relative aspect-video overflow-hidden rounded-xl bg-orange-500 shadow-md text-white p-4">
                <div class="text-4xl font-bold mt-4">{{ props.totalPerkembangan }}<span class="text-4xl align-top">%</span></div>
                <div class="text-sm font-medium mt-2">Baduta Stunting yang Mendapatkan Terapi</div>
                <ClipboardList class="absolute right-2 top-4 w-25 h-25 opacity-20" />
            </div>

            <!-- Total Stunting -->
            <div class="relative aspect-video overflow-hidden rounded-xl bg-pink-600 shadow-md text-white p-4">
                <div class="text-4xl font-bold mt-4 mr-5">{{ props.persentasebaduta }}<span class="text-4xl align-top">%</span></div>
                <div class="text-sm font-medium mt-2 mr-5">Baduta yang Terkena Stunting</div>
                <ActivitySquare class="absolute right-2 top-4 w-25 h-25 opacity-20" />
            </div>

            <!-- Total Stunting -->
            <div class="relative aspect-video overflow-hidden rounded-xl bg-yellow-600 shadow-md text-white p-4">
                <div class="text-4xl font-bold mt-4 mr-5">{{ props.persentasebumil }}<span class="text-4xl align-top">%</span></div>
                <div class="text-sm font-medium mt-2 mr-5">Bumil yang Terkena Stunting</div>
                <ActivitySquare class="absolute right-2 top-4 w-25 h-25 opacity-20" />
            </div>
            </div>
        </div>
        </div>
    </template>