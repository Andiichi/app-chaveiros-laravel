<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>

    <Head title="Meu Chaveiro QRCODE Emergencial">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    </Head>

    <div class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] lg:justify-center lg:p-8">
        <div
            class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0">
            <main
                class="flex w-full max-w-[335px] flex-col-reverse overflow-hidden rounded-lg lg:max-w-4xl lg:flex-row">
                <div
                    class="flex-1 rounded-br-lg rounded-bl-lg bg-white p-6 pb-12 text-base leading-[20px] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] lg:rounded-tl-lg lg:rounded-br-none lg:p-20">
                    <h1 class="mb-1 font-medium">
                        🚀 Meu Chaveiro QRCODE Emergencial
                    </h1>
                    <p class="mb-2 text-[#706f6c]">
                        Para deixar registrado o que é mais importante em emergencias que posso passar o seu ente
                        querido ou pet!
                    </p>

                    <ul class="flex gap-3 text-base leading-normal">
                        <li>
                            <Link href="/register"
                                class="inline-block rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-base leading-normal text-white hover:border-black hover:bg-black">
                                Testar agora
                            </Link>
                        </li>
                        <li>
                            <Link href="/login"
                                class="inline-block rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-base leading-normal text-white hover:border-black hover:bg-black">
                                Entrar
                            </Link>
                        </li>
                        
                    </ul>
                </div>

            </main>
        </div>
    </div>
</template>
