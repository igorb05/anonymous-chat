<script setup>
import {ref, nextTick, watch} from 'vue';
import SystemMessage from '@/Components/SystemMessage.vue';
import MessageBubble from '@/Components/MessageBubble.vue';

const props = defineProps({
    messages: {
        type: Array,
        required: true
    },
    username: {
        type: String,
        required: true
    }
});

const messagesContainer = ref(null);

const scrollToBottom = () => {
    nextTick(() => {
        if (messagesContainer.value) {
            messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
        }
    });
};

watch(() => props.messages.length, () => {
    scrollToBottom();
});

defineExpose({
    scrollToBottom
});
</script>

<template>
    <div
        ref="messagesContainer"
        class="flex-1 px-6 py-6 overflow-y-auto custom-scrollbar"
    >
        <div class="max-w-4xl mx-auto space-y-4">
            <TransitionGroup
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0 translate-y-4"
                enter-to-class="opacity-100 translate-y-0"
            >
                <template
                    v-for="(message, index) in messages"
                    :key="message.id || index"
                >
                    <SystemMessage
                        v-if="message.type === 'system'"
                        :username="message.username"
                        :message="message"
                    />
                    <div
                        v-else
                        class="flex"
                        :class="message.username === username ? 'justify-end' : 'justify-start'"
                    >
                        <MessageBubble
                            :message="message"
                            :is-own="message.username === username"
                        />
                    </div>
                </template>
            </TransitionGroup>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgb(172, 184, 42) transparent;
}

.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(172, 184, 42, 0.4);
    border-radius: 0;
    transition: background 0.2s ease;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgb(112, 108, 236);
}
</style>
