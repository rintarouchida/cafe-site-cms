<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import MediaField from '@/components/MediaField.vue';
import RichTextEditor from '@/components/RichTextEditor.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store, update } from '@/routes/admin/posts';
import type { PickerMedia, PostVisibility } from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: 'お知らせ', href: index() }] },
});

const props = defineProps<{
    post: {
        id: number;
        title: string;
        slug: string;
        body: string;
        visibility: PostVisibility;
        scheduled_at: string | null;
    } | null;
    thumbnail: PickerMedia | null;
    wasPublished: boolean;
    minScheduledAt: string;
    urlPrefix: string;
}>();

const title = props.post ? 'お知らせを編集' : 'お知らせを追加';
const image = ref(props.thumbnail);

const form = useForm({
    title: props.post?.title ?? '',
    slug: props.post?.slug ?? '',
    body: props.post?.body ?? '',
    visibility: props.post?.visibility ?? 'draft',
    scheduled_at: props.post?.scheduled_at ?? '',
    thumbnail_id: null as number | null,
});

const urlWillChange = computed(
    () =>
        props.wasPublished &&
        form.slug !== '' &&
        form.slug !== props.post?.slug,
);

const save = () => {
    form.thumbnail_id = image.value?.id ?? null;
    form.submit(props.post ? update(props.post.id) : store());
};
</script>

<template>
    <Head :title="title" />

    <form
        class="grid max-w-3xl gap-5 p-4 md:p-6"
        novalidate
        @submit.prevent="save"
    >
        <h1 class="text-xl font-semibold">{{ title }}</h1>
        <div class="grid gap-2">
            <Label for="title">タイトル</Label>
            <Input id="title" v-model="form.title" maxlength="100" />
            <InputError :message="form.errors.title" />
        </div>
        <div class="grid gap-2">
            <span id="body-label" class="text-sm font-medium">本文</span>
            <RichTextEditor v-model="form.body" labelledby="body-label" />
            <p v-if="$page.props.demo" class="text-sm text-muted-foreground">
                デモでは、リンクは保存するときに外れます。
            </p>
            <InputError :message="form.errors.body" />
        </div>
        <div class="grid gap-2" role="group" aria-labelledby="thumbnail-label">
            <span id="thumbnail-label" class="text-sm font-medium"
                >画像(任意)</span
            >
            <MediaField v-model="image" />
            <InputError :message="form.errors.thumbnail_id" />
        </div>
        <div class="grid gap-2">
            <Label for="slug">ページのURL(任意)</Label>
            <p class="text-sm break-all text-muted-foreground">
                {{ urlPrefix
                }}<strong>{{ form.slug || '(自動で決まります)' }}</strong>
            </p>
            <Input
                id="slug"
                v-model="form.slug"
                maxlength="120"
                autocapitalize="none"
                aria-describedby="slug_help"
            />
            <p id="slug_help" class="text-sm text-muted-foreground">
                半角の英数字とハイフンが使えます。例:winter-menu
            </p>
            <p
                v-if="urlWillChange"
                class="text-sm font-medium text-amber-700"
                role="status"
            >
                URLを変えると、以前のURLではこのお知らせを開けなくなります。
            </p>
            <InputError :message="form.errors.slug" />
        </div>
        <fieldset class="grid gap-2">
            <legend class="mb-2 text-sm font-medium">公開の状態</legend>
            <label class="flex items-center gap-2 text-sm">
                <input v-model="form.visibility" type="radio" value="draft" />
                下書き(サイトには出ません)
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input
                    v-model="form.visibility"
                    type="radio"
                    value="published"
                />
                {{ wasPublished ? '公開' : '今すぐ公開' }}
            </label>
            <label v-if="!wasPublished" class="flex items-center gap-2 text-sm">
                <input
                    v-model="form.visibility"
                    type="radio"
                    value="scheduled"
                />
                日時を指定して公開
            </label>
            <InputError :message="form.errors.visibility" />
            <div v-if="form.visibility === 'scheduled'" class="mt-1 grid gap-2">
                <Label for="scheduled_at">公開する日時(日本時間)</Label>
                <Input
                    id="scheduled_at"
                    v-model="form.scheduled_at"
                    type="datetime-local"
                    :min="minScheduledAt"
                    class="w-60 max-w-full"
                />
                <InputError :message="form.errors.scheduled_at" />
            </div>
        </fieldset>
        <div class="flex gap-3">
            <Button type="submit" :disabled="form.processing">保存する</Button>
            <Button variant="outline" as-child>
                <Link :href="index()">戻る</Link>
            </Button>
        </div>
    </form>
</template>
