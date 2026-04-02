import {ref, onUnmounted} from 'vue';

/**
 * Composable для управления WebSocket подключением к чату
 */
export function useChatWebSocket(roomCode) {
    const channel = ref(null);
    const isConnected = ref(false);

    const connect = (handlers = {}) => {
        const {onUserJoined, onUserLeft, onTyping, onMessageSent, onRoomExpiring, onError} = handlers;

        try {
            channel.value = window.Echo.private(`chat.${roomCode}`)
                .listen('.user.joined', (e) => onUserJoined?.(e))
                .listen('.user.left', (e) => onUserLeft?.(e))
                .listen('.user.typing', (e) => onTyping?.(e))
                .listen('.message.sent', (e) => onMessageSent?.(e))
                .listen('.room.expiring', (e) => onRoomExpiring?.(e));

            isConnected.value = true;
        } catch (err) {
            console.error('WebSocket connection error:', err);
            isConnected.value = false;
            onError?.(err);
        }
    };

    const disconnect = () => {
        if (!channel.value) return;

        // leaveChannel для публичных и private каналов
        // leave только для presence (join)
        window.Echo.leaveChannel(`private-chat.${roomCode}`);
        channel.value = null;
        isConnected.value = false;
    };

    onUnmounted(disconnect);

    return {
        isConnected,
        connect,
        disconnect,
    };
}

