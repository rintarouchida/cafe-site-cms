<script setup lang="ts">
import { useHttp } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { picker, store } from '@/routes/admin/media';
import type { Paginated, PickerMedia } from '@/types';

withDefaults(defineProps<{ text?: string }>(), { text: '画像を選ぶ' });

const emit = defineEmits<{ select: [media: PickerMedia] }>();

const open = ref(false);
const media = ref<PickerMedia[]>([]);
const page = ref(0);
const hasMore = ref(false);
const loadFailed = ref(false);

const list = useHttp<Record<string, never>, Paginated<PickerMedia>>({});
const upload = useHttp<{ image: File | null }, PickerMedia>({ image: null });

const loadMore = async () => {
    loadFailed.value = false;

    try {
        const result = await list.get(
            picker.url({ query: { page: page.value + 1 } }),
        );
        media.value.push(...result.data);
        page.value = result.current_page;
        hasMore.value = result.current_page < result.last_page;
    } catch {
        loadFailed.value = true;
    }
};

const show = () => {
    open.value = true;
    media.value = [];
    page.value = 0;
    hasMore.value = false;
    upload.clearErrors();
    void loadMore();
};

const choose = (item: PickerMedia) => {
    emit('select', item);
    open.value = false;
};

const uploadFile = async (event: Event) => {
    const input = event.target as HTMLInputElement;
    upload.image = input.files?.[0] ?? null;
    input.value = '';

    if (!upload.image) {
        return;
    }

    upload.clearErrors();

    try {
        choose(await upload.post(store.url()));
    } catch {
        // 入力エラーは upload.errors に入る。それ以外の失敗もここで伝える
        if (!upload.hasErrors) {
            upload.setError(
                'image',
                '登録できませんでした。画像の大きさを確認して、もう一度お試しください。',
            );
        }
    }
};
</script>

<template>
    <Button type="button" variant="outline" @click="show">{{ text }}</Button>

    <Dialog v-model:open="open">
        <DialogContent class="max-h-[90svh] overflow-y-auto sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle>画像を選ぶ</DialogTitle>
                <DialogDescription>
                    {{
                        $page.props.demo
                            ? '登録済みの画像から選びます。デモでは、新しい画像は登録できません。'
                            : '登録済みの画像から選ぶか、新しい画像を登録します。'
                    }}
                </DialogDescription>
            </DialogHeader>

            <div v-if="!$page.props.demo" class="grid gap-2">
                <Label for="picker-upload">新しい画像を登録</Label>
                <input
                    id="picker-upload"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full text-sm file:mr-3 file:cursor-pointer file:rounded-md file:border file:border-input file:bg-background file:px-3 file:py-1.5 file:font-medium"
                    :disabled="upload.processing"
                    @change="uploadFile"
                />
                <p v-if="upload.processing" class="text-sm" role="status">
                    登録しています…
                </p>
                <InputError :message="upload.errors.image" />
            </div>

            <ul class="grid grid-cols-3 gap-2 sm:grid-cols-4">
                <li v-for="item in media" :key="item.id">
                    <button
                        type="button"
                        class="block w-full overflow-hidden rounded-md border focus-visible:ring-[3px] focus-visible:ring-ring focus-visible:outline-none"
                        :aria-label="`${item.alt || `画像${item.id}`}を選ぶ`"
                        @click="choose(item)"
                    >
                        <img
                            :src="item.thumb_url"
                            alt=""
                            loading="lazy"
                            class="aspect-square w-full object-cover"
                        />
                    </button>
                </li>
            </ul>
            <p v-if="list.processing" class="text-sm" role="status">
                読み込んでいます…
            </p>
            <p v-else-if="loadFailed" class="text-sm text-red-600" role="alert">
                画像を読み込めませんでした。
            </p>
            <p v-else-if="!media.length" class="text-sm">
                登録済みの画像はありません。
            </p>
            <Button
                v-if="(hasMore || loadFailed) && !list.processing"
                type="button"
                variant="outline"
                @click="loadMore"
            >
                {{ loadFailed ? 'もう一度読み込む' : 'もっと見る' }}
            </Button>
        </DialogContent>
    </Dialog>
</template>
