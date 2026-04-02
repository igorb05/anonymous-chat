<script setup>
import {onMounted} from 'vue';
import {Head} from "@inertiajs/vue3";
import Container from '@/Containers/Container.vue';
import ChatHeader from '@/Components/ChatHeader.vue';
import MessageInput from '@/Components/MessageInput.vue';
import MessageFeed from '@/Components/MessageFeed.vue';

import {useChatWebSocket} from '@/Composables/useChatWebSocket.js';
import {useChatMessages} from '@/Composables/useChatMessages.js';
import {useTypingIndicator} from '@/Composables/useTypingIndicator.js';
import {useNotificationSound} from '@/Composables/useNotificationSound.js';

const props = defineProps({
    roomCode: {
        type: String,
        required: true
    },
    roomName: {
        type: String,
        default: ''
    },
    username: {
        type: String,
        required: true
    },
    messages: {
        type: Array,
        default: () => []
    }
});

const {messages, addMessage, sendMessage, initializeMessages} = useChatMessages(
    props.roomCode,
    props.username
);

const {typingText, handleTypingEvent, someoneIsTyping, startTyping, stopTyping} = useTypingIndicator(
    props.roomCode,
    props.username
);

const {play: playNotificationSound, isEnabled: soundEnabled, toggle: toggleSound} = useNotificationSound(
    props.roomCode,
    props.username
);

const {connect} = useChatWebSocket(props.roomCode);

onMounted(() => {
    initializeMessages(props.messages);

    connect({
        onUserJoined: (event) => {
            addMessage({
                type: 'system',
                event_type: event.event_type,
                username: event.username,
                created_at: event.timestamp || new Date().toISOString()
            });
        },
        onUserLeft: (event) => {
            addMessage({
                type: 'system',
                event_type: event.event_type,
                username: event.username,
                created_at: event.timestamp || new Date().toISOString()
            });
        },
        onTyping: (event) => {
            handleTypingEvent(event);
        },
        onMessageSent: (event) => {
            if (event.username !== props.username) {
                addMessage({
                    username: event.username,
                    message: event.message,
                    created_at: event.timestamp || new Date().toISOString()
                });
                playNotificationSound();
            }
        },
        onRoomExpiring: (event) => {
            addMessage({
                type: 'system',
                event_type: 'expiring',
                text: event.text,
                username: 'system',
                created_at: event.timestamp || new Date().toISOString(),
            });
        },
    });
});

const handleSendMessage = async (messageText) => {
    const success = await sendMessage(messageText);
    if (success) {
        stopTyping();
    }
};

const handleTyping = () => {
    startTyping();
};
</script>

<template>
    <Head :title="`Приятного общения – ${roomName || roomCode}`" />
    <div class="h-dvh flex flex-col overflow-hidden">
        <Container>
            <ChatHeader
                :room-code="roomCode"
                :username="username"
                :sound-enabled="soundEnabled"
                @toggle-sound="toggleSound"
            />
        </Container>

        <MessageFeed
            :messages="messages"
            :username="username"
        />

        <MessageInput
            :show="someoneIsTyping"
            :typing-text="typingText"
            @send="handleSendMessage"
            @typing="handleTyping"
        />
    </div>
</template>
