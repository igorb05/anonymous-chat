<script setup>
import {ref} from 'vue';
import {useForm, router, Head} from '@inertiajs/vue3';
import Container from '@/Containers/Container.vue';
import Button from '@/Components/Button.vue';
import TextInput from '@/Components/TextInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import FormHeading from '@/Components/FormHeading.vue';

const form = useForm({
    name: null,
    password: null,
    expires_at: null,
});

const joinCode = ref('');

const create = () => {
    form.post('/room/store');
};

const joinByCode = () => {
    if (!joinCode.value.trim()) return;
    router.visit(`/room/${joinCode.value.trim()}/entry`);
};
</script>

<template>
    <Head title="Создание комнаты" />
    <Container>
        <div class="max-w-md mx-auto my-[20vh]">
            <FormHeading title="Новая комната" subtitle="Создайте пространство и поделитесь кодом"/>
            <form class="space-y-6">
                <div class="flex flex-col space-y-2">
                    <InputLabel>Название</InputLabel>
                    <TextInput
                        name="name"
                        type="text"
                        v-model="form.name"
                        placeholder="Введите название..."
                        :error="form.errors.name"
                    />
                </div>
                <div class="flex flex-col space-y-2">
                    <InputLabel>Пароль</InputLabel>
                    <TextInput
                        name="password"
                        type="password"
                        v-model="form.password"
                        placeholder="Введите пароль..."
                        :error="form.errors.password"
                    />
                </div>
                <div class="flex flex-col space-y-2">
                    <InputLabel>Активна до</InputLabel>
                    <SelectInput
                        name="expires_at"
                        v-model="form.expires_at"
                        :error="form.errors.expires_at"
                    >
                        <option :value="null" selected>--- выбрать ––</option>
                        <option :value="1">1 час</option>
                        <option :value="3">3 часа</option>
                        <option :value="6">6 часов</option>
                        <option :value="12">12 часов</option>
                        <option :value="24">24 часа</option>
                    </SelectInput>
                </div>
            </form>
            <Button
                @click="create"
                width-class="w-full"
            >
                Создать
            </Button>
            <!-- Войти по коду -->
            <div class="mt-6 pt-5 border-t border-moody-blue-500/20">
                <p class="font-mono text-[10px] tracking-widest uppercase text-center text-trendy-green-500/35 mb-3">
                    Уже есть код?
                </p>
                <div class="flex gap-2">
                    <TextInput
                        v-model="joinCode"
                        @keydown.enter="joinByCode"
                        type="text"
                        maxlength="8"
                        placeholder="Введите код..."
                        class="flex-1"
                    />

                    <button
                        @click="joinByCode"
                        :disabled="!joinCode.trim()"
                        type="button"
                        class="flex items-center justify-center w-[46px] shrink-0
                        border border-moody-blue-400/40 bg-moody-blue-800/25 text-moody-blue-400
                        hover:bg-moody-blue-800/50 hover:border-moody-blue-400/70
                        hover:shadow-[0_0_10px_rgba(134,138,243,0.2)]
                        disabled:opacity-35 disabled:cursor-not-allowed
                        transition-all duration-200 cursor-pointer"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M13.5 4.5L21 12m0 0-7.5 7.5M21 12H3"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </Container>
</template>
