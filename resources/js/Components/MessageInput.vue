<script setup>
import {computed, ref} from 'vue';
import TypingIndicator from '@/Components/TypingIndicator.vue';

defineProps({
    typingText: {
        type: String,
        default: ''
    },
    show: {
        type: Boolean,
        default: false
    },
});

const emit = defineEmits(['send', 'typing']);

const currentMessage = ref('');
const charCount = computed(() => currentMessage.value.length);
const charWarn = computed(() => charCount.value > 900);

const handleInput = () => {
    emit('typing');
};

const handleSubmit = () => {
    if (!currentMessage.value.trim()) return;
    emit('send', currentMessage.value);
    currentMessage.value = '';
};
</script>

<template>
    <div class="relative">
        <!-- Индикатор печати -->
        <div class="h-6 px-4 sm:px-6">
            <TypingIndicator
                :show="show"
                :typing-text="typingText"
            />
        </div>
        <div class="border-t border-trendy-green-500/20 pt-3 pb-4 px-4 sm:px-6">
            <form
                class="flex gap-2 max-w-4xl mx-auto"
                @submit.prevent="handleSubmit"
            >
                <input
                    v-model="currentMessage"
                    type="text"
                    placeholder="Введите сообщение..."
                    maxlength="1000"
                    class="flex-1 min-w-0 font-mono text-sm tracking-wide
                       px-4 py-2.5
                       bg-[#0d110d]/80 text-trendy-green-300
                       border border-trendy-green-500/25
                       placeholder:text-trendy-green-500/28
                       outline-none caret-trendy-green-500
                       transition-all duration-200
                       focus:border-trendy-green-500/55 focus:shadow-[0_0_0_3px_rgba(172,184,42,0.07)]"
                    @input="handleInput"
                    @keydown.enter.prevent="handleSubmit"
                />

                <button
                    type="submit"
                    :disabled="!currentMessage.trim()"
                    class="flex items-center justify-center w-11 sm:w-[46px] shrink-0
                       border border-moody-blue-400/40 bg-moody-blue-800/30 text-moody-blue-400
                       hover:bg-moody-blue-800/55 hover:border-moody-blue-400/70
                       hover:shadow-[0_0_10px_rgba(134,138,243,0.2)]
                       disabled:opacity-30 disabled:cursor-not-allowed
                       transition-all duration-200 cursor-pointer"
                >
                    <svg class="size-4 -rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/>
                    </svg>
                </button>
            </form>
            <!-- Счетчик количества вводимых символов -->
            <div
                class="text-right mt-1.5 pr-[54px] font-mono text-[10px] tracking-widest transition-colors duration-200"
                :class="charWarn ? 'text-red-400/60' : 'text-trendy-green-500/25'"
            >
                {{ charCount }} / 1000
            </div>
        </div>
    </div>
</template>
