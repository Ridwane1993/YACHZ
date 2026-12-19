<script setup>
defineProps({
    direction: {
        type: String,
        default: 'right',
        validator: (value) => ['right', 'up-right', 'left', 'up'].includes(value),
    },
});
</script>

<template>
    <svg
        class="app-arrow-icon"
        :class="`app-arrow-icon-${direction}`"
        aria-hidden="true"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.8"
        stroke-linecap="round"
        stroke-linejoin="round"
        focusable="false"
    >
        <template v-if="direction === 'right'">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
        </template>
        <template v-else-if="direction === 'up-right'">
            <path d="M7 17 17 7" />
            <path d="M7 7h10v10" />
        </template>
        <template v-else-if="direction === 'left'">
            <path d="M19 12H5" />
            <path d="m12 19-7-7 7-7" />
        </template>
        <template v-else>
            <path d="M12 19V5" />
            <path d="m5 12 7-7 7 7" />
        </template>
    </svg>
</template>

<style scoped>
.app-arrow-icon {
    display: inline-block;
    width: 1em;
    height: 1em;
    flex: 0 0 auto;
    vertical-align: -0.125em;
}
</style>
