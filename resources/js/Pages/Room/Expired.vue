<script setup>
import {Head, Link} from '@inertiajs/vue3';
</script>

<template>
    <Head title="404" />

    <div class="relative min-h-screen bg-[#080c08] overflow-hidden flex flex-col items-center justify-center px-6"
         style="background-image: repeating-linear-gradient(0deg, transparent, transparent 3px, rgba(172,184,42,0.022) 3px, rgba(172,184,42,0.022) 4px)">

        <div class="pointer-events-none fixed inset-0"
             style="background: repeating-linear-gradient(0deg, rgba(0,0,0,0.12) 0px, rgba(0,0,0,0.12) 1px, transparent 1px, transparent 4px); opacity: 0.28;"/>

        <div class="pointer-events-none fixed inset-0"
             style="background: radial-gradient(ellipse at center, transparent 50%, rgba(0,0,0,0.72) 100%);"/>

        <div class="relative z-10 flex flex-col items-center gap-5 text-center">
            <!-- Код ошибки -->
            <div
                class="font-mono font-bold text-red-400/70"
                style="
                    font-size: clamp(56px, 12vw, 96px);
                    letter-spacing: 0.1em;
                    text-shadow: 0 0 20px rgba(248,113,113,0.25);
                    animation: flicker 4s ease-in-out infinite;
                "
            >
                404
            </div>
            <!-- Разделитель -->
            <div class="flex justify-center gap-3 w-48">
                <span class="font-mono text-[8px] tracking-[0.2em] text-red-400/30">///</span>
            </div>

            <h1 class="font-mono font-bold tracking-[0.2em] uppercase text-red-400/60"
                style="font-size: clamp(14px, 3vw, 20px)">
                сессия уничтожена
            </h1>

            <p class="font-mono text-[11px] tracking-widest uppercase leading-relaxed max-w-xs"
               style="color: rgba(172,184,42,0.3)">
                время жизни комнаты истекло<br>
                все данные удалены без следа
            </p>

            <Link
                href="/"
                class="font-mono text-[11px] font-bold tracking-widest uppercase
                       px-7 py-2.5 mt-2
                       bg-trendy-green-500/70 text-[#080c08]
                       shadow-[3px_3px_0px_0px_rgba(172,184,42,0.3)]
                       hover:bg-trendy-green-500 hover:shadow-[3px_3px_0px_0px_rgba(172,184,42,0.5)]
                       active:translate-x-[3px] active:translate-y-[3px] active:shadow-none
                       transition-all duration-150"
            >
                ← вернуться
            </Link>
        </div>
    </div>
</template>

<style scoped>
@keyframes flicker {
    0%, 100% {
        opacity: 1;
    }
    92% {
        opacity: 1;
    }
    93% {
        opacity: 0.4;
    }
    94% {
        opacity: 1;
    }
    96% {
        opacity: 0.6;
    }
    97% {
        opacity: 1;
    }
}
</style>
