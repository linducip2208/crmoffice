<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    client: Object,
    invoices: Array,
    projects: Array,
    tickets: Array,
});

const logout = () => router.post('/portal/logout');

const statusBadge = (s) => {
    const map = {
        paid: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        sent: 'bg-amber-50 text-amber-800 ring-amber-200',
        partial: 'bg-amber-50 text-amber-800 ring-amber-200',
        overdue: 'bg-red-50 text-red-700 ring-red-200',
        draft: 'bg-stone-100 text-stone-600 ring-stone-200',
    };
    return map[s] ?? 'bg-stone-100 text-stone-600 ring-stone-200';
};
</script>

<template>
    <Head title="Portal Dashboard" />

    <div class="min-h-screen bg-stone-50">
        <header class="bg-white border-b border-stone-200 sticky top-0 z-30">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-widest font-bold text-stone-400">Portal Klien</p>
                    <h1 class="text-lg sm:text-xl font-extrabold tracking-tight truncate">{{ client.company_name }}</h1>
                </div>
                <button @click="logout" class="text-sm font-medium text-stone-600 hover:text-stone-900 px-3 py-2 rounded-lg hover:bg-stone-100 transition focus-visible:outline-2 focus-visible:outline-emerald-600">Keluar</button>
            </div>
        </header>

        <main class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8 grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            <section class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm" aria-labelledby="h-inv">
                <div class="flex items-center justify-between mb-3">
                    <h2 id="h-inv" class="font-bold text-[15px]">Tagihan terbaru</h2>
                    <Link href="/portal/invoices" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Lihat semua</Link>
                </div>
                <ul class="text-sm space-y-2" v-if="invoices.length">
                    <li v-for="inv in invoices" :key="inv.id" class="flex items-center justify-between gap-2 py-1.5 border-b border-stone-100 last:border-0">
                        <span class="font-mono text-[13px] font-semibold truncate">{{ inv.number }}</span>
                        <span :class="['text-[11px] font-bold uppercase tracking-wide px-2 py-0.5 rounded-full ring-1', statusBadge(inv.status)]">{{ inv.status }}</span>
                    </li>
                </ul>
                <p v-else class="text-sm text-stone-400 py-6 text-center">Belum ada tagihan.<br><span class="text-xs">Invoice baru akan muncul di sini.</span></p>
            </section>

            <section class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm" aria-labelledby="h-prj">
                <div class="flex items-center justify-between mb-3">
                    <h2 id="h-prj" class="font-bold text-[15px]">Proyek aktif</h2>
                    <Link href="/portal/projects" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Lihat semua</Link>
                </div>
                <ul class="text-sm space-y-3" v-if="projects.length">
                    <li v-for="p in projects" :key="p.id" class="py-1">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="font-medium truncate">{{ p.name }}</span>
                            <span class="text-xs text-stone-500 tabular-nums flex-shrink-0">{{ p.progress }}%</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-stone-100 overflow-hidden" role="progressbar" :aria-valuenow="p.progress" aria-valuemin="0" aria-valuemax="100" :aria-label="'Progress ' + p.name">
                            <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-600" :style="{ width: Math.min(100, Math.max(0, p.progress)) + '%' }"></div>
                        </div>
                    </li>
                </ul>
                <p v-else class="text-sm text-stone-400 py-6 text-center">Belum ada proyek visible.<br><span class="text-xs">Hubungi tim kami untuk info.</span></p>
            </section>

            <section class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm" aria-labelledby="h-tkt">
                <div class="flex items-center justify-between mb-3">
                    <h2 id="h-tkt" class="font-bold text-[15px]">Tiket support</h2>
                    <Link href="/portal/tickets" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Lihat semua</Link>
                </div>
                <ul class="text-sm space-y-2" v-if="tickets.length">
                    <li v-for="t in tickets" :key="t.id" class="py-1.5 border-b border-stone-100 last:border-0">
                        <span class="block truncate font-medium">{{ t.subject }}</span>
                        <span class="text-xs text-stone-500">Tiket #{{ t.id }}</span>
                    </li>
                </ul>
                <p v-else class="text-sm text-stone-400 py-6 text-center">Belum ada tiket.<br><span class="text-xs">Buat tiket bila butuh bantuan.</span></p>
                <Link href="/portal/tickets/create" class="mt-3 inline-flex w-full items-center justify-center text-sm font-semibold text-white bg-gradient-to-br from-emerald-600 to-teal-600 px-4 py-2.5 rounded-xl hover:brightness-105 transition">Buat tiket baru</Link>
            </section>
        </main>
    </div>
</template>
