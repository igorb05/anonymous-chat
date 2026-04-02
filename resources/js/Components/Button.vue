<script setup>
import {computed, useAttrs} from 'vue';
import {Link} from '@inertiajs/vue3';

const props = defineProps({
    thisLink: {
        type: Boolean,
        default: false
    },
    widthClass: {
        type: String,
        default: 'w-max'
    }
});

const attrs = useAttrs();
const component = computed(() => props.thisLink ? Link : 'button');
</script>

<template>
    <component
        :is="component"
        v-bind="attrs"
        :class="[
            widthClass,
            'relative inline-block',
            'px-8 py-4 my-10',
            'font-mono font-semibold text-sm tracking-widest uppercase',
            'text-trendy-green-500 border border-trendy-green-600',
            'bg-transparent',
            'shadow-[4px_4px_0px_0px_var(--color-trendy-green-800)]',
            'hover:bg-trendy-green-950 hover:text-trendy-green-300 hover:border-trendy-green-400',
            'hover:shadow-[4px_4px_0px_0px_var(--color-moody-blue-700)]',
            'active:shadow-none active:translate-x-1 active:translate-y-1',
            'disabled:opacity-40 disabled:cursor-not-allowed disabled:active:translate-x-0 disabled:active:translate-y-0 disabled:active:shadow-[4px_4px_0px_0px_var(--color-trendy-green-800)]',
            'transition-all duration-150 cursor-pointer',
        ]"
    >
        <slot/>
    </component>
</template>
