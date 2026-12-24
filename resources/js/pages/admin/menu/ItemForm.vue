<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import MediaField from '@/components/MediaField.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index } from '@/routes/admin/menu';
import { store, update } from '@/routes/admin/menu/items';
import type { PickerMedia } from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: 'メニュー', href: index() }] },
});

const props = defineProps<{
    item: {
        id: number;
        menu_category_id: number;
        name: string;
        price: number;
        description: string | null;
        is_sold_out: boolean;
        sort_order: number;
    } | null;
    image: PickerMedia | null;
    categories: { id: number; name: string }[];
}>();

const title = props.item ? '商品を編集' : '商品を追加';
const image = ref(props.image);

const form = useForm({
    menu_category_id: props.item?.menu_category_id ?? props.categories[0]?.id,
    name: props.item?.name ?? '',
    price: props.item?.price ?? '',
    description: props.item?.description ?? '',
    is_sold_out: props.item?.is_sold_out ?? false,
    sort_order: props.item?.sort_order ?? 0,
    image_id: null as number | null,
});

const save = () => {
    form.image_id = image.value?.id ?? null;
    form.submit(props.item ? update(props.item.id) : store());
};

const fieldClass =
    'w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm';
</script>

<template>
    <Head :title="title" />

    <form
        class="grid max-w-2xl gap-5 p-4 md:p-6"
        novalidate
        @submit.prevent="save"
    >
        <h1 class="text-xl font-semibold">{{ title }}</h1>
        <div class="grid gap-2">
            <Label for="menu_category_id">カテゴリ</Label>
            <select
                id="menu_category_id"
                v-model="form.menu_category_id"
                :class="fieldClass"
            >
                <option
                    v-for="category in categories"
                    :key="category.id"
                    :value="category.id"
                >
                    {{ category.name }}
                </option>
            </select>
            <InputError :message="form.errors.menu_category_id" />
        </div>
        <div class="grid gap-2">
            <Label for="name">商品名</Label>
            <Input id="name" v-model="form.name" maxlength="100" />
            <InputError :message="form.errors.name" />
        </div>
        <div class="grid gap-2">
            <Label for="price">価格(税込、円)</Label>
            <Input
                id="price"
                v-model="form.price"
                type="number"
                inputmode="numeric"
                min="0"
                class="w-40"
            />
            <InputError :message="form.errors.price" />
        </div>
        <div class="grid gap-2">
            <Label for="description">説明(任意)</Label>
            <textarea
                id="description"
                v-model="form.description"
                rows="3"
                maxlength="500"
                :class="fieldClass"
            />
            <InputError :message="form.errors.description" />
        </div>
        <div class="grid gap-2" role="group" aria-labelledby="item-image-label">
            <span id="item-image-label" class="text-sm font-medium"
                >画像(任意)</span
            >
            <MediaField v-model="image" />
            <InputError :message="form.errors.image_id" />
        </div>
        <Label class="flex items-center gap-2">
            <Checkbox v-model="form.is_sold_out" />
            品切れにする(サイトに「品切れ」と表示します)
        </Label>
        <div class="grid gap-2">
            <Label for="sort_order">表示順(小さい順)</Label>
            <Input
                id="sort_order"
                v-model="form.sort_order"
                type="number"
                min="0"
                max="9999"
                class="w-28"
            />
            <InputError :message="form.errors.sort_order" />
        </div>
        <div class="flex gap-3">
            <Button type="submit" :disabled="form.processing">保存する</Button>
            <Button variant="outline" as-child>
                <Link :href="index()">戻る</Link>
            </Button>
        </div>
    </form>
</template>
