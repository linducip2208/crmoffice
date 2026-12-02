<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Undangan Kedaluwarsa" />

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 bg-stone-50">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-stone-200 p-6 sm:p-8 text-center">
            <div class="mx-auto mb-4 w-12 h-12 rounded-full bg-amber-50 ring-1 ring-amber-200 flex items-center justify-center" aria-hidden="true">
                <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            </div>
            <h1 class="text-xl font-extrabold tracking-tight mb-2">Undangan tidak valid atau kedaluwarsa</h1>
            <p class="text-sm text-stone-500 mb-6">Minta manajer akun Anda untuk mengirim ulang undangan.</p>
            <Link href="/portal/login" class="inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900 rounded">Kembali ke login</Link>
        </div>
    </div>
</template>
