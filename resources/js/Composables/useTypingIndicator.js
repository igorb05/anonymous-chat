import {ref, computed, onUnmounted} from 'vue';
import axios from 'axios';

const debounce = (fn, delay) => {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
};

/**
 * Composable для управления индикатором печати в чате
 * Отслеживает, кто печатает, и отправляет уведомления о своей печати
 */
export function useTypingIndicator(roomCode, currentUsername, timeout = 1000) {

    const typingUsers = ref([]);
    let typingTimeout = null;

    const addTypingUser = (username) => {
        if (!typingUsers.value.includes(username)) {
            typingUsers.value.push(username);
        }
    };

    const removeTypingUser = (username) => {
        typingUsers.value = typingUsers.value.filter(u => u !== username);
    };

    const handleTypingEvent = ({username, isTyping}) => {
        isTyping ? addTypingUser(username) : removeTypingUser(username);
    };

    const notifyTyping = async (isTyping) => {
        try {
            await axios.post(`/message/${roomCode}/typing`, {
                username: currentUsername,
                is_typing: isTyping,
            });
        } catch (e) {
            console.error('Typing notify error:', e);
        }
    };

    const startTyping = debounce(() => {
        void notifyTyping(true);
        clearTimeout(typingTimeout);
        typingTimeout = setTimeout(stopTyping, timeout);
    }, 300);

    const stopTyping = () => {
        clearTimeout(typingTimeout);
        void notifyTyping(false);
    };

    const otherTypingUsers = computed(() =>
        typingUsers.value.filter(u => u !== currentUsername)
    );

    const someoneIsTyping = computed(() => otherTypingUsers.value.length > 0);

    const typingText = computed(() => {
        const users = otherTypingUsers.value;
        if (users.length === 0) return '';
        if (users.length === 1) return `${users[0]} печатает...`;
        if (users.length === 2) return `${users[0]} и ${users[1]} печатают...`;
        return `${users[0]} и ещё ${users.length - 1} печатают...`;
    });

    onUnmounted(stopTyping);

    return {
        typingText,
        someoneIsTyping,
        handleTypingEvent,
        startTyping,
        stopTyping,
    };
}
