<script setup>
import { ref } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const show = ref(false);

const submit = () => {
    form.post('/portal/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Portal Login" />

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 bg-stone-50">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-stone-200 p-6 sm:p-8">
            <div class="flex items-center gap-2.5 mb-4" aria-hidden="true">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center text-white font-extrabold" style="background: linear-gradient(135deg,#10b981,#0d9488)">c</span>
                <span class="font-extrabold tracking-tight">{{ $page.props.appName ?? 'crmoffice' }}</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight mb-1">Customer Portal</h1>
            <p class="text-sm text-stone-500 mb-6">Masuk untuk melihat proyek, tagihan, dan tiket Anda.</p>

            <form @submit.prevent="submit" class="space-y-4" novalidate>
                <div>
                    <label for="portal-email" class="block text-sm font-medium text-stone-700 mb-1">Email</label>
                    <input
                        id="portal-email"
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        required
                        autofocus
                        class="w-full rounded-xl border-stone-300 focus:ring-emerald-500 focus:border-emerald-500"
                        :aria-invalid="!!form.errors.email"
                    />
                    <p v-if="form.errors.email" class="mt-1 text-sm text-red-600" role="alert">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label for="portal-password" class="block text-sm font-medium text-stone-700 mb-1">Password</label>
                    <div class="relative">
                        <input
                            id="portal-password"
                            v-model="form.password"
                            :type="show ? 'text' : 'password'"
                            autocomplete="current-password"
                            required
                            class="w-full rounded-xl border-stone-300 focus:ring-emerald-500 focus:border-emerald-500 pr-16"
                        />
                        <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'" class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-semibold text-stone-500 hover:text-stone-800 px-2 py-1 rounded">
                            {{ show ? 'Sembunyi' : 'Lihat' }}
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-stone-600 cursor-pointer">
                    <input v-model="form.remember" type="checkbox" class="rounded text-emerald-600 focus:ring-emerald-500" />
                    Ingat saya
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-gradient-to-br from-emerald-600 to-teal-600 hover:brightness-105 text-white font-semibold rounded-xl py-3 disabled:opacity-60 transition"
                >
                    {{ form.processing ? 'Memproses…' : 'Masuk' }}
                </button>
            </form>
        </div>
    </div>
</template>
