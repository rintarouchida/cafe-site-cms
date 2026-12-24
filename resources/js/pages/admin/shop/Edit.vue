<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import BusinessHoursForm from '@/components/shop/BusinessHoursForm.vue';
import ShopSettingForm from '@/components/shop/ShopSettingForm.vue';
import SpecialClosures from '@/components/shop/SpecialClosures.vue';
import { edit } from '@/routes/admin/shop';
import type { BusinessHour, ShopSetting, SpecialClosure } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: '店舗情報', href: edit() }],
    },
});

defineProps<{
    shop: ShopSetting;
    hours: BusinessHour[];
    closures: SpecialClosure[];
    today: string;
}>();
</script>

<template>
    <Head title="店舗情報" />

    <div class="flex max-w-3xl flex-col gap-6 p-4 md:p-6">
        <h1 class="text-xl font-semibold">店舗情報</h1>
        <ShopSettingForm :shop="shop" />
        <BusinessHoursForm :hours="hours" />
        <SpecialClosures :closures="closures" :today="today" />
    </div>
</template>
