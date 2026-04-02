import {ref, onMounted, watch} from 'vue';

/**
 * Composable для управления звуком уведомлений в чате
 * Поддерживает включение/выключение звука с сохранением настройки в localStorage
 */
export function useNotificationSound(
    roomCode = null,
    username = null,
    soundPath = '/sounds/notification.mp3'
) {
    const sound = ref(null);
    const isLoaded = ref(false);

    const storageKey = roomCode && username
        ? `chat_sound_${roomCode}_${username}`
        : 'chat_sound_global';

    const loadPreference = () => {
        try {
            const stored = localStorage.getItem(storageKey);
            return stored !== null ? stored === 'true' : true;
        } catch {
            return true;
        }
    };

    const isEnabled = ref(loadPreference());

    onMounted(() => {
        sound.value = new Audio(soundPath);
        sound.value.volume = 0.3;
        sound.value.addEventListener('canplaythrough', () => {
            isLoaded.value = true;
        });
    });

    watch(isEnabled, (val) => {
        try {
            localStorage.setItem(storageKey, String(val));
        } catch {
            // localStorage недоступен
        }
    });

    const play = () => {
        if (!isEnabled.value || !sound.value || !isLoaded.value) return;
        sound.value.currentTime = 0;
        sound.value.play().catch(() => {
        });
    };

    const toggle = () => {
        isEnabled.value = !isEnabled.value;
    };

    const setVolume = (volume) => {
        if (sound.value) {
            sound.value.volume = Math.max(0, Math.min(1, volume));
        }
    };

    return {
        isEnabled,
        isLoaded,
        play,
        toggle,
        setVolume,
    };
}
