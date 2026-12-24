<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import MediaCard from '@/components/media/MediaCard.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store } from '@/routes/admin/media';
import type { Paginated, PickerMedia } from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: '画像', href: index() }] },
});

defineProps<{ media: Paginated<PickerMedia & { usages: string[] }> }>();

const form = useForm<{ image: File | null; alt: string }>({
    image: null,
    alt: '',
});
const fileInput = ref<HTMLInputElement | null>(null);

const save = () =>
    form.submit(store(), {
        onSuccess: () => {
            form.reset();

            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },
    });
</script>

<template>
    <Head title="画像" />

    <div class="grid gap-6 p-4 md:p-6">
        <h1 class="text-xl font-semibold">画像</h1>

        <p v-if="$page.props.demo" class="text-sm">
            デモでは、画像の登録と削除はできません。説明の編集は試せます。
        </p>
        <Card v-else class="max-w-3xl">
            <CardHeader>
                <CardTitle as="h2">新しい画像を登録</CardTitle>
            </CardHeader>
            <CardContent>
                <form class="grid gap-4" novalidate @submit.prevent="save">
                    <div class="grid gap-2">
                        <Label for="image">画像ファイル</Label>
                        <input
                            id="image"
                            ref="fileInput"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            aria-describedby="image_help"
                            class="w-full text-sm file:mr-3 file:cursor-pointer file:rounded-md file:border file:border-input file:bg-background file:px-3 file:py-1.5 file:font-medium"
                            @change="
                                form.image =
                                    ($event.target as HTMLInputElement)
                                        .files?.[0] ?? null
                            "
                        />
                        <p
                            id="image_help"
                            class="text-sm text-muted-foreground"
                        >
                            JPEG、PNG、WebP。1枚10MBまで。撮影場所などの情報は自動で取り除きます。
                        </p>
                        <InputError :message="form.errors.image" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="alt">画像の説明(任意)</Label>
                        <Input
                            id="alt"
                            v-model="form.alt"
                            maxlength="200"
                            aria-describedby="alt_help"
                        />
                        <p id="alt_help" class="text-sm text-muted-foreground">
                            画像が見えない方に、読み上げで伝える文です。例:窓際の席とコーヒー
                        </p>
                        <InputError :message="form.errors.alt" />
                    </div>
                    <Button
                        type="submit"
                        class="justify-self-start"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? '登録しています…' : '登録する' }}
                    </Button>
                </form>
            </CardContent>
        </Card>

        <ul
            v-if="media.data.length"
            class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
        >
            <li v-for="item in media.data" :key="item.id">
                <MediaCard :media="item" />
            </li>
        </ul>
        <p v-else>登録済みの画像はありません。</p>
        <PaginationLinks :page="media" />
    </div>
</template>
