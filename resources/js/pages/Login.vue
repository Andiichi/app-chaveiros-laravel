<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login.store'), {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <Head title="Login - Meu Chaveiro QRCODE">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    </Head>

    <div class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] lg:justify-center lg:p-8">
        <div class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow">
            <main class="flex w-full max-w-[335px] flex-col overflow-hidden rounded-lg lg:max-w-md">
                <div class="flex-1 rounded-lg bg-white p-6 pb-12 text-base leading-[20px] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] lg:p-12">

                    <!-- Header -->
                    <div class="mb-8 text-center">
                        <h1 class="mb-2 text-2xl font-semibold">
                            Entrar
                        </h1>
                        <p class="text-sm text-[#706f6c]">
                            Acesse sua conta para gerenciar seus chaveiros
                        </p>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="submit" class="space-y-4">

                        <!-- Email Input -->
                        <div class="flex flex-col">
                            <label for="email" class="mb-2 text-sm font-medium">
                                Email
                            </label>
                            <input
                                id="email"
                                v-model="form.email"
                                type="email"
                                required
                                placeholder="seu@email.com"
                                class="rounded-md border border-[#d3d3d0] bg-white px-4 py-2.5 text-base placeholder-[#b0b0ac] transition-colors focus:border-[#1b1b18] focus:outline-none focus:ring-1 focus:ring-[#1b1b18]"
                                :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': form.errors.email }"
                            />
                            <p v-if="form.errors.email" class="mt-1 text-xs text-red-500">
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <!-- Password Input -->
                        <div class="flex flex-col">
                            <label for="password" class="mb-2 text-sm font-medium">
                                Senha
                            </label>
                            <input
                                id="password"
                                v-model="form.password"
                                type="password"
                                required
                                placeholder="Sua senha"
                                class="rounded-md border border-[#d3d3d0] bg-white px-4 py-2.5 text-base placeholder-[#b0b0ac] transition-colors focus:border-[#1b1b18] focus:outline-none focus:ring-1 focus:ring-[#1b1b18]"
                                :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': form.errors.password }"
                            />
                            <p v-if="form.errors.password" class="mt-1 text-xs text-red-500">
                                {{ form.errors.password }}
                            </p>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <input
                                id="remember"
                                v-model="form.remember"
                                type="checkbox"
                                class="h-4 w-4 cursor-pointer rounded border-[#d3d3d0] text-[#1b1b18] focus:ring-[#1b1b18]"
                            />
                            <label for="remember" class="ml-2 cursor-pointer text-sm text-[#706f6c]">
                                Lembrar-me
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full rounded-md border border-black bg-[#1b1b18] px-5 py-2.5 text-base font-medium text-white transition-colors hover:bg-black disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ form.processing ? 'Entrando...' : 'Entrar' }}
                        </button>

                        <!-- Error Message -->
                        <div v-if="form.errors.general" class="rounded-md bg-red-50 p-3 text-sm text-red-700">
                            {{ form.errors.general }}
                        </div>
                    </form>

                    <!-- Links -->
                    <div class="mt-6 border-t border-[#d3d3d0] pt-6 text-center text-sm">
                        <p class="text-[#706f6c]">
                            Não tem conta?
                            <Link href="/register" class="font-medium text-[#1b1b18] hover:underline">
                                Criar conta
                            </Link>
                        </p>
                    </div>
                </div>
            </main>
        </div>
    </div>
</template>
