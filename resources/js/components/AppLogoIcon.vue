<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <!-- Símbolo ProviderG: barras en currentColor (índigo o blanco) y acento coral fijo. -->
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="10 10 88 84"
        aria-hidden="true"
        :class="className"
        v-bind="$attrs"
    >
        <rect x="30" y="12" width="52" height="12" rx="6" fill="currentColor" />
        <rect x="15" y="29" width="32" height="12" rx="6" fill="currentColor" />
        <rect x="12" y="46" width="28" height="12" rx="6" fill="currentColor" />
        <rect x="56" y="46" width="40" height="12" rx="6" fill="#FF6B4A" />
        <rect x="15" y="63" width="32" height="12" rx="6" fill="currentColor" />
        <rect x="74" y="63" width="20" height="12" rx="6" fill="currentColor" />
        <rect x="30" y="80" width="58" height="12" rx="6" fill="currentColor" />
    </svg>
</template>
