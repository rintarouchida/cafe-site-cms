<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { dashboard } from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'ホーム', href: dashboard() }],
    },
});

const user = usePage().props.auth.user;
</script>

<template>
    <Head title="ホーム" />

    <div class="p-4 md:p-6">
        <Heading
            :title="`${user.name}さん、こんにちは`"
            description="メニューから、編集したい項目を選んでください。"
        />
    </div>
</template>
