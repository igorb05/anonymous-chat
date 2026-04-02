<script setup>
import {Head, useForm} from '@inertiajs/vue3';
import Container from '@/Containers/Container.vue';
import Button from '@/Components/Button.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import FormHeading from '@/Components/FormHeading.vue';

const props = defineProps({
    roomCode: {
        type: String,
        required: true
    },
    roomName: {
        type: String,
        default: ''
    },
    roomPassword: {
        type: Boolean,
        default: false
    }
});

const form = useForm({
    username: null,
    password: null
});

const entry = () => {
    form.post(`/room/${props.roomCode}/join`);
};
</script>

<template>
    <Head title="Войти в комнату" />
    <Container>
        <div class="max-w-md mx-auto mt-[20vh]">
            <form class="space-y-6">
                <FormHeading :title="roomName || roomCode" subtitle="Представьтесь, чтобы начать общение" />
                <div class="flex flex-col space-y-2">
                    <InputLabel>
                        Ваше имя
                    </InputLabel>
                    <TextInput
                        type="text"
                        v-model="form.username"
                        :error="form.errors.username"
                        required
                    />
                </div>

                <div v-if="roomPassword" class="flex flex-col space-y-2">
                    <InputLabel>
                        Пароль для входа
                    </InputLabel>
                    <TextInput
                        v-model="form.password"
                        type="password"
                        placeholder="Введите пароль..."
                        :error="form.errors.password"
                        required
                    />
                </div>

                <Button
                    @click="entry"
                    type="submit"
                    width-class="w-full"
                    :disabled="form.processing"
                >
                    {{ form.processing ? 'Вход...' : 'Зайти' }}
                </Button>
            </form>
        </div>
    </Container>
</template>
