<script setup>
import { ref } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';

const props = defineProps({
    contact: Object,
    token: String,
});

const form = useForm({
    password: '',
    password_confirmation: '',
});

const show = ref(false);

const submit = () => {
    form.post(`/portal/accept-invitation/${props.token}`, {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Aktivasi Undangan" />

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 bg-stone-50">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-stone-200 p-6 sm:p-8">
            <div class="flex items-center gap-2.5 mb-4" aria-hidden="true">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center text-white font-extrabold" style="background: linear-gradient(135deg,#10b981,#0d9488)">c</span>
                <span class="font-extrabold tracking-tight">Portal Klien</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight mb-1">Halo, {{ contact.first_name }}</h1>
            <p class="text-sm text-stone-500 mb-6">Buat password untuk mengakses portal klien Anda.</p>

            <form @submit.prevent="submit" class="space-y-4" novalidate>
                <div>
                    <label for="inv-password" class="block text-sm font-medium text-stone-700 mb-1">Password baru</label>
                    <div class="relative">
                        <input
                            id="inv-password"
                            v-model="form.password"
                            :type="show ? 'text' : 'password'"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="w-full rounded-xl border-stone-300 focus:ring-emerald-500 focus:border-emerald-500 pr-16"
                            :aria-invalid="!!form.errors.password"
                        />
                        <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'" class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-semibold text-stone-500 hover:text-stone-800 px-2 py-1 rounded">
                            {{ show ? 'Sembunyi' : 'Lihat' }}
                        </button>
                    </div>
                    <p v-if="form.errors.password" class="mt-1 text-sm text-red-600" role="alert">{{ form.errors.password }}</p>
                    <p v-else class="mt-1 text-xs text-stone-400">Minimal 8 karakter.</p>
                </div>

                <div>
                    <label for="inv-password-confirm" class="block text-sm font-medium text-stone-700 mb-1">Konfirmasi password</label>
                    <input
                        id="inv-password-confirm"
                        v-model="form.password_confirmation"
                        type="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        class="w-full rounded-xl border-stone-300 focus:ring-emerald-500 focus:border-emerald-500"
                    />
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-gradient-to-br from-emerald-600 to-teal-600 hover:brightness-105 text-white font-semibold rounded-xl py-3 disabled:opacity-60 transition"
                >
                    {{ form.processing ? 'Mengaktifkan…' : 'Aktifkan akun' }}
                </button>
            </form>
        </div>
    </div>
</template>
