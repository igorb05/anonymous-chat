<script setup>
import {Link} from '@inertiajs/vue3';
import OnlineCounter from '@/Components/OnlineCounter.vue';

defineProps({
    roomCode: {
        type: String,
        required: true
    },
    username: {
        type: String,
        required: true
    },
    soundEnabled: {
        type: Boolean,
        default: true
    },
});

const emit = defineEmits(['toggle-sound']);

const copyRoomCode = async (code) => {
    await navigator.clipboard.writeText(code);
};
</script>

<template>
    <div class="flex items-center justify-between gap-3 py-3 px-0 border-b border-trendy-green-500/20">
        <div class="flex items-center gap-2.5 min-w-0">

            <div class="hidden sm:block size-2 shrink-0 bg-trendy-green-500 shadow-[0_0_6px_rgba(172,184,42,0.6)]"
                 style="animation: px-pulse 1.8s ease-in-out infinite"/>

            <div class="min-w-0">
                <div class="flex items-center gap-1.5">
                    <h3 class="font-bold uppercase tracking-widest text-trendy-green-500 text-sm sm:text-lg"
                        style="text-shadow: 0 0 10px rgba(172,184,42,0.25)">
                        <span class="hidden sm:inline">Комната: </span>{{ roomCode }}
                    </h3>
                    <!-- Кнопка копирования -->
                    <button
                        class="relative flex items-center justify-center size-[22px] shrink-0 border border-trendy-green-500/15 text-trendy-green-500/35 hover:text-calypso-400 hover:border-calypso-400/40 transition-colors duration-200 cursor-pointer"
                        title="Скопировать код комнаты"
                        @click="copyRoomCode(roomCode)"
                    >
                        <svg class="size-3" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.4"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="4" width="8" height="8" rx="1"/>
                            <path d="M2 10V2h8"/>
                        </svg>
                    </button>
                </div>

                <p class="text-[10px] tracking-widest uppercase text-trendy-green-500/40">
                    <span class="uppercase text-calypso-400/60 font-bold">
                        <OnlineCounter :room-code="roomCode"/>
                    </span>
                    &nbsp;онлайн
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button
                class="flex items-center justify-center size-8 border border-trendy-green-500/20 text-trendy-green-500/50 hover:text-trendy-green-500 hover:border-trendy-green-500/50 hover:shadow-[0_0_8px_rgba(172,184,42,0.2)] transition-all duration-200 cursor-pointer"
                :title="soundEnabled ? 'Отключить звук' : 'Включить звук'"
                @click="$emit('toggle-sound')"
            >
                <!-- Звук вкл -->
                <svg v-if="soundEnabled" class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                     stroke-width="1.5" stroke-linecap="round">
                    <path d="M2 5.5h2l3-3v11l-3-3H2z"/>
                    <path d="M11 4.5c1.5 1 1.5 5.5 0 6.5"/>
                    <path d="M13 2.5c2.5 2 2.5 8.5 0 11"/>
                </svg>
                <!-- Звук выкл -->
                <svg v-else class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round">
                    <path d="M2 5.5h2l3-3v11l-3-3H2z"/>
                    <line x1="12" y1="4" x2="16" y2="12"/>
                    <line x1="16" y1="4" x2="12" y2="12"/>
                </svg>
            </button>

            <Link
                href="/room/leave"
                method="post"
                as="button"
                class="flex items-center justify-center size-8 border border-trendy-green-500/20 text-trendy-green-500/50 hover:text-trendy-green-500 hover:border-trendy-green-500/50 hover:shadow-[0_0_8px_rgba(172,184,42,0.2)] transition-all duration-200 cursor-pointer"
                title="Покинуть комнату"
            >
                <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2H3a1 1 0 00-1 1v10a1 1 0 001 1h3"/>
                    <path d="M10 11l3-3-3-3"/>
                    <line x1="13" y1="8" x2="6" y2="8"/>
                </svg>
            </Link>

            <div class="w-px h-5 bg-trendy-green-500/20 mx-1"/>

            <div
                class="font-mono text-[11px] font-bold tracking-widest uppercase px-3 py-1 border border-moody-blue-400/40 bg-moody-blue-800/30 text-moody-blue-400 max-w-7xl sm:max-w-[120px] truncate">
                {{ username }}
            </div>
        </div>
    </div>
</template>

<style>
@keyframes px-pulse {
    0%, 100% {
        opacity: 1;
        box-shadow: 0 0 6px rgba(172, 184, 42, 0.6);
    }
    50% {
        opacity: 0.3;
        box-shadow: none;
    }
}
</style>
