<script setup>
import {ref, onMounted, onUnmounted} from 'vue'
import {Head, Link} from '@inertiajs/vue3'
import Container from '@/Containers/Container.vue';
import Button from '@/Components/Button.vue';

const dots = ref('');
let interval;

onMounted(() => {
    interval = setInterval(() => {
        if (dots.value.length >= 3) {
            dots.value = '';
        } else {
            dots.value += '.';
        }
    }, 700);
});

onUnmounted(() => {
    clearInterval(interval);
});
</script>

<template>
    <Head title="Приватное общение без регистрации" />

    <div class="relative min-h-screen bg-[#0d110d] overflow-hidden">
        <div class="pointer-events-none absolute inset-0 z-0"
             style="
                background-image:
                    linear-gradient(rgba(172,184,42,0.06) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(172,184,42,0.06) 1px, transparent 1px);
                background-size: 64px 64px;
                mask-image: radial-gradient(ellipse at 15% 85%, rgba(0,0,0,0.6) 0%, transparent 55%);
             ">
        </div>
        <!-- Виньетка -->
        <div class="pointer-events-none absolute inset-0 z-10"
             style="background: radial-gradient(ellipse at center, transparent 50%, rgba(0,0,0,0.72) 100%);">
        </div>
        <!-- Сканлайны поверх всего -->
        <div class="pointer-events-none absolute inset-0 z-20"
             style="
                background: repeating-linear-gradient(
                    0deg,
                    rgba(0,0,0,0.13) 0px, rgba(0,0,0,0.13) 1px,
                    transparent 1px, transparent 4px
                );
             ">
        </div>

        <div class="relative z-30">
            <Container>
                <header class="flex flex-row justify-between items-end py-5"
                        style="border-bottom: 1px solid rgba(172,184,42,0.2)">

                    <Link
                        class="font-tiny! text-2xl sm:text-3xl font-bold uppercase tracking-widest"
                        style="
                            color: #acb82a;
                            text-shadow: 0 0 12px rgba(172,184,42,0.35), 0 0 30px rgba(172,184,42,0.12);
                            animation: logo-pulse 5s ease-in-out infinite;
                        "
                        href="/"
                    >
                        Анонимный чат
                    </Link>

                    <Link
                        class="font-tiny! text-lg font-bold transition-all duration-300"
                        style="
                            color: rgba(172,184,42,0.45);
                            border: 1px solid rgba(172,184,42,0.2);
                            width: 32px; height: 32px;
                            display: flex; align-items: center; justify-content: center;
                        "
                        href="/"
                        onmouseover="this.style.color='#acb82a'; this.style.borderColor='rgba(172,184,42,0.6)'; this.style.boxShadow='0 0 8px rgba(172,184,42,0.25)'"
                        onmouseout="this.style.color='rgba(172,184,42,0.45)'; this.style.borderColor='rgba(172,184,42,0.2)'; this.style.boxShadow='none'"
                    >
                        ?
                    </Link>
                </header>
            </Container>

            <Container>
                <div class="relative mt-[18vh] sm:mt-[28vh]">
                    <div class="flex flex-col sm:flex-row gap-6 items-start xl:items-start"
                         style="animation: fade-up 0.9s ease-out both">

                        <h1 class="flex-1 font-bold leading-[1.06]"
                            style="
                                font-family: 'Courier New', monospace;
                                font-size: clamp(38px, 7.5vw, 84px);
                                color: #acb82a;
                                text-shadow: 0 0 20px rgba(172,184,42,0.25);
                            "
                        >
                            приватное
                            <span
                                class="italic"
                                style="
                                    color: #868af3;
                                    text-shadow: 0 0 16px rgba(134,138,243,0.32);
                                    animation: blue-breathe 6s ease-in-out infinite;
                                "
                            >
                                общение
                            </span>
                            <br>без регистрации
                        </h1>

                        <img src="/icons/logo.svg"
                             alt="logo"
                             class="hidden sm:block size-32 sm:size-40 lg:size-60"
                             style="
                                width: clamp(110px, 13vw, 190px);
                                height: auto;
                                filter: drop-shadow(0 0 12px rgba(172,184,42,0.2));
                                animation: float-pixel 7s ease-in-out infinite;
                            "
                        >
                    </div>

                    <div style="animation: fade-up 0.9s ease-out 0.45s both">
                        <Button
                            href="/room/create"
                            this-link
                            style="margin-top: clamp(28px, 5vh, 52px);"
                        >
                            Начать беседу
                        </Button>
                    </div>

                </div>
            </Container>
        </div>
    </div>
</template>

<style>
@keyframes logo-pulse {
    0%, 100% {
        text-shadow: 0 0 10px rgba(172, 184, 42, 0.3);
    }
    50% {
        text-shadow: 0 0 20px rgba(172, 184, 42, 0.45), 0 0 40px rgba(172, 184, 42, 0.12);
    }
}

@keyframes blue-breathe {
    0%, 100% {
        text-shadow: 0 0 14px rgba(134, 138, 243, 0.28);
    }
    50% {
        text-shadow: 0 0 22px rgba(134, 138, 243, 0.45), 0 0 50px rgba(134, 138, 243, 0.12);
    }
}

@keyframes float-pixel {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes fade-up {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes dot-blink {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0;
    }
}
</style>
