<script setup>
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <div v-if="page.props.flash?.success" class="store-flash store-flash-success" role="status">{{ page.props.flash.success }}</div>
    <div v-if="page.props.flash?.notice" class="store-flash" role="status">{{ page.props.flash.notice }}</div>
</template>
