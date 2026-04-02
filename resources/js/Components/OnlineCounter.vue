<script setup>
import {ref, onMounted, onUnmounted} from 'vue'

const props = defineProps({
    roomCode: {
        type: String,
        required: true,
    }
});

const onlineCount = ref(0);
let channel = null;

onMounted(() => {
    channel = window.Echo.join(`room.${props.roomCode}`)
        // приходит список ВСЕХ кто сейчас в канале
        .here((users) => {
            onlineCount.value = users.length
        })

        .joining((user) => {
            onlineCount.value++
        })

        .leaving((user) => {
            onlineCount.value = Math.max(0, onlineCount.value - 1)
            void axios.post(`/room/${props.roomCode}/participant/remove`, {
                username: user.username
            });
        })

        .error((error) => {
            console.error('Presence channel error:', error);
        })
});

onUnmounted(() => {
    if (channel) {
        window.Echo.leave(`room.${props.roomCode}`);
    }
});
</script>

<template>
    <span>{{ onlineCount }}</span>
</template>
