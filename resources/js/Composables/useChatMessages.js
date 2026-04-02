import {ref} from 'vue';
import axios from 'axios';

/**
 * Composable для управления сообщениями в чате
 * Отвечает за хранение, отправку и добавление сообщений
 */
export function useChatMessages(roomCode, username) {
    const messages = ref([]);
    const isSending = ref(false);
    const error = ref(null);

    const addMessage = (message) => {
        messages.value.push(message);
    };

    const initializeMessages = (initial) => {
        messages.value = [...initial];
    };

    const sendMessage = async (text) => {
        if (!text?.trim() || isSending.value) return false;

        isSending.value = true;
        error.value = null;

        try {
            const socketId = window.Echo.socketId();

            const response = await axios.post(
                `/message/${roomCode}/store`, {
                    username, message: text
                },
                {
                    headers: {
                        'X-Socket-ID': socketId
                    }
                }
            );

            addMessage(response.data);
            return true;
        } catch (err) {
            console.error('Send message error:', err);
            error.value = err.message;
            return false;
        } finally {
            isSending.value = false;
        }
    };

    return {
        messages,
        isSending,
        error,
        addMessage,
        sendMessage,
        initializeMessages,
    };
}
