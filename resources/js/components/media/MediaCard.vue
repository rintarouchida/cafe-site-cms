<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import DeleteButton from '@/components/DeleteButton.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { destroy, update } from '@/routes/admin/media';
import type { PickerMedia } from '@/types';

const props = defineProps<{ media: PickerMedia & { usages: string[] } }>();

const form = useForm({ alt: props.media.alt ?? '' });
const save = () =>
    form.submit(update(props.media.id), { preserveScroll: true });
</script>

<template>
    <article class="grid gap-3 rounded-xl border p-3">
        <img
            :src="media.thumb_url"
            :alt="media.alt ?? ''"
            loading="lazy"
            class="aspect-4/3 w-full rounded-md object-cover"
        />
        <form class="grid gap-2" novalidate @submit.prevent="save">
            <Label :for="`alt-${media.id}`">画像の説明</Label>
            <Input :id="`alt-${media.id}`" v-model="form.alt" maxlength="200" />
            <InputError :message="form.errors.alt" />
            <div class="flex justify-between gap-2">
                <Button type="submit" size="sm" :disabled="form.processing">
                    説明を保存
                </Button>
                <DeleteButton
                    v-if="!media.usages.length && !$page.props.demo"
                    :action="destroy(media.id)"
                    title="画像を削除しますか?"
                    description="削除した画像は元に戻せません。"
                    :label="`${media.alt || `画像${media.id}`}を削除`"
                />
            </div>
        </form>
        <p
            v-if="media.usages.length"
            class="text-sm break-words text-muted-foreground"
        >
            使用中のため削除できません:{{ media.usages.join('、') }}
        </p>
    </article>
</template>
