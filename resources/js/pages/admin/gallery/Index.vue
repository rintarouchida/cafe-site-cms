<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import GalleryPhotoCard from '@/components/gallery/GalleryPhotoCard.vue';
import type { GalleryPhoto } from '@/components/gallery/GalleryPhotoCard.vue';
import InputError from '@/components/InputError.vue';
import MediaPicker from '@/components/MediaPicker.vue';
import { index, store } from '@/routes/admin/gallery';
import type { PickerMedia } from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: 'ギャラリー', href: index() }] },
});

defineProps<{ photos: GalleryPhoto[] }>();

const form = useForm<{ media_id: number | null }>({ media_id: null });

const add = (media: PickerMedia) => {
    form.media_id = media.id;
    form.submit(store(), { preserveScroll: true });
};
</script>

<template>
    <Head title="ギャラリー" />

    <div class="grid gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold">ギャラリー</h1>
            <MediaPicker text="写真を追加" @select="add" />
        </div>
        <InputError :message="form.errors.media_id" />

        <ul
            v-if="photos.length"
            class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3"
        >
            <li v-for="photo in photos" :key="photo.id">
                <GalleryPhotoCard :photo="photo" />
            </li>
        </ul>
        <p v-else>写真はまだありません。「写真を追加」から選んでください。</p>
    </div>
</template>
