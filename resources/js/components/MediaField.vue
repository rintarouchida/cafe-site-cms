<script setup lang="ts">
import MediaPicker from '@/components/MediaPicker.vue';
import { Button } from '@/components/ui/button';
import type { PickerMedia } from '@/types';

/** 選んだ画像の表示、選び直し、取り消し */
const image = defineModel<PickerMedia | null>({ required: true });
</script>

<template>
    <div class="flex flex-wrap items-center gap-3">
        <img
            v-if="image"
            :src="image.thumb_url"
            :alt="image.alt ?? '選んだ画像'"
            class="size-24 rounded-md border object-cover"
        />
        <MediaPicker
            :text="image ? '選び直す' : '画像を選ぶ'"
            @select="(media) => (image = media)"
        />
        <Button
            v-if="image"
            type="button"
            variant="ghost"
            @click="image = null"
        >
            画像を外す
        </Button>
    </div>
</template>
