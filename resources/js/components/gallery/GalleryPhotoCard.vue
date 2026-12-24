<script lang="ts">
import type { PickerMedia } from '@/types';

export type GalleryPhoto = {
    id: number;
    caption: string | null;
    is_visible: boolean;
    sort_order: number;
    image: PickerMedia;
};
</script>

<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import DeleteButton from '@/components/DeleteButton.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { destroy, update } from '@/routes/admin/gallery';

const props = defineProps<{ photo: GalleryPhoto }>();

const form = useForm({
    caption: props.photo.caption ?? '',
    is_visible: props.photo.is_visible,
    sort_order: props.photo.sort_order,
});

const save = () =>
    form.submit(update(props.photo.id), { preserveScroll: true });
</script>

<template>
    <article class="grid gap-3 rounded-xl border p-3">
        <img
            :src="photo.image.thumb_url"
            :alt="photo.image.alt ?? ''"
            loading="lazy"
            class="aspect-4/3 w-full rounded-md object-cover"
        />
        <form class="grid gap-3" novalidate @submit.prevent="save">
            <div class="grid gap-2">
                <Label :for="`caption-${photo.id}`">説明文(任意)</Label>
                <Input
                    :id="`caption-${photo.id}`"
                    v-model="form.caption"
                    maxlength="200"
                />
                <InputError :message="form.errors.caption" />
            </div>
            <div class="flex items-center gap-4">
                <Label :for="`order-${photo.id}`">表示順</Label>
                <Input
                    :id="`order-${photo.id}`"
                    v-model="form.sort_order"
                    type="number"
                    min="0"
                    max="9999"
                    class="w-24"
                />
                <Label class="flex items-center gap-2">
                    <Checkbox v-model="form.is_visible" />
                    サイトに表示
                </Label>
            </div>
            <InputError :message="form.errors.sort_order" />
            <div class="flex justify-between gap-2">
                <Button type="submit" size="sm" :disabled="form.processing">
                    保存
                </Button>
                <DeleteButton
                    text="外す"
                    confirm-text="外す"
                    :action="destroy(photo.id)"
                    title="ギャラリーから外しますか?"
                    description="説明文と表示順の設定は消えます。画像そのものは残ります。"
                    :label="`${photo.caption || `写真${photo.id}`}をギャラリーから外す`"
                />
            </div>
        </form>
    </article>
</template>
