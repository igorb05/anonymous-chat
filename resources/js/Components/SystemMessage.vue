<script setup>
defineProps({
    username: {
        type: String,
        required: true
    },
    message: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <div class="flex justify-center py-1 pointer-events-none">
        <div
            class="font-mono text-[10px] font-bold tracking-widest uppercase px-3 py-1 border rounded-xs"
            :class="{
                'text-calypso-400 border-calypso-400/30 bg-calypso-500/8': message.event_type === 'joined',
                'text-trendy-green-700 border-trendy-green-800/40 bg-trendy-green-950/50': message.event_type === 'left',
                'text-red-400 border-red-500/30 bg-red-500/8': message.event_type === 'expiring',
            }"
        >
            <!-- joined / left - показываем имя пользователя -->
            <template v-if="message.event_type !== 'expiring'">
                <span :class="{
                    'text-calypso-300': message.event_type === 'joined',
                    'text-trendy-green-600': message.event_type === 'left',
                }">
                    {{ username }}
                </span>
                {{ message.event_type === 'joined' ? ' вошёл в чат' : ' вышел' }}
            </template>
            <!-- expiring - системное предупреждение без имени -->
            <template v-else>
                ⚠ {{ message.text }}
            </template>
        </div>
    </div>
</template>
