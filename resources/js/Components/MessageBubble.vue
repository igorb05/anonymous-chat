<script setup>
defineProps({
    message: {
        type: Object,
        required: true
    },
    isOwn: {
        type: Boolean,
        required: true
    }
});

const now = () => new Date().toLocaleTimeString('ru-RU', {hour: '2-digit', minute: '2-digit'});
const formatTime = (ts) => {
    if (!ts) return now();
    const d = new Date(ts);
    return isNaN(d.getTime()) ? now() : d.toLocaleTimeString('ru-RU', {hour: '2-digit', minute: '2-digit'});
};
</script>

<template>
    <div
        class="flex w-full"
        :class="isOwn ? 'justify-end' : 'justify-start'"
        style="animation: msg-appear 0.2s ease-out both"
    >
        <div
            class="relative max-w-[75%] sm:max-w-sm md:max-w-md px-4 py-3 font-mono text-sm leading-relaxed"
            :class="isOwn ? [
                'bg-moody-blue-800 border border-moody-blue-600 text-steel-blue-200',
                'rounded-xl rounded-br-none',
                'shadow-[-3px_3px_0px_0px_rgba(172,184,42,0.5)]',
            ] : [
                'bg-trendy-green-900 border border-trendy-green-700 text-trendy-green-300',
                'rounded-xl rounded-bl-none',
                'shadow-[3px_3px_0px_0px_rgba(92,76,223,0.6)]',
            ]"
        >
            <div class="text-[10px] font-bold tracking-widest uppercase mb-1.5"
                 :class="isOwn ? 'text-moody-blue-400 opacity-70' : 'text-trendy-green-400'"
            >
                {{ message.username }}
            </div>

            <div style="overflow-wrap: anywhere; word-break: break-word">
                {{ message.message }}
            </div>

            <div
                class="text-[10px] mt-1.5 opacity-45 tracking-wide"
                :class="isOwn ? 'text-right text-steel-blue-300' : 'text-left text-trendy-green-400'"
            >
                {{ formatTime(message.created_at) }}
            </div>

            <div
                v-if="isOwn"
                class="absolute -bottom-px right-[-5px] w-[5px] h-2.5 bg-moody-blue-800"
                style="
                    border-right: 1px solid #5c4cdf;
                    border-bottom: 1px solid #5c4cdf;
                    clip-path: polygon(0 0, 100% 100%, 0 100%);
                "
            />
            <div
                v-else
                class="absolute -bottom-px left-[-5px] w-[5px] h-2.5 bg-trendy-green-900"
                style="
                    border-left: 1px solid #65701b;
                    border-bottom: 1px solid #65701b;
                    clip-path: polygon(100% 0, 100% 100%, 0 100%);
                "
            />
        </div>
    </div>
</template>

<style scoped>
@keyframes msg-appear {
    from {
        opacity: 0;
        transform: translateY(5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
