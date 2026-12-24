<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import DeleteButton from '@/components/DeleteButton.vue';
import CategoryForm from '@/components/menu/CategoryForm.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { index } from '@/routes/admin/menu';
import { destroy as destroyCategory } from '@/routes/admin/menu/categories';
import { create, destroy, edit } from '@/routes/admin/menu/items';

type Item = {
    id: number;
    name: string;
    price: number;
    is_sold_out: boolean;
    thumb_url: string | null;
};

defineOptions({
    layout: { breadcrumbs: [{ title: 'メニュー', href: index() }] },
});

defineProps<{
    categories: {
        id: number;
        name: string;
        sort_order: number;
        items: Item[];
    }[];
}>();

const editing = ref<number | null>(null);
</script>

<template>
    <Head title="メニュー" />

    <div class="grid max-w-4xl gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold">メニュー</h1>
            <Button v-if="categories.length" as-child>
                <Link :href="create()">商品を追加</Link>
            </Button>
        </div>

        <p v-if="!categories.length">
            まずカテゴリを追加してください。例:コーヒー、焼き菓子
        </p>

        <Card v-for="category in categories" :key="category.id">
            <CardHeader>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <CardTitle as="h2" class="break-all">
                        {{ category.name }}
                    </CardTitle>
                    <div class="flex gap-2">
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            :aria-expanded="editing === category.id"
                            :aria-label="`カテゴリ「${category.name}」を編集`"
                            @click="
                                editing =
                                    editing === category.id ? null : category.id
                            "
                        >
                            {{ editing === category.id ? '閉じる' : '編集' }}
                        </Button>
                        <DeleteButton
                            :action="destroyCategory(category.id)"
                            title="カテゴリを削除しますか?"
                            :description="`「${category.name}」を削除します。商品が残っている場合は削除できません。`"
                            :label="`カテゴリ「${category.name}」を削除`"
                        />
                    </div>
                </div>
            </CardHeader>
            <CardContent class="grid gap-4">
                <CategoryForm
                    v-if="editing === category.id"
                    :category="category"
                    @saved="editing = null"
                />
                <ul v-if="category.items.length" class="divide-y border-y">
                    <li
                        v-for="item in category.items"
                        :key="item.id"
                        class="flex items-center gap-3 py-2"
                    >
                        <img
                            v-if="item.thumb_url"
                            :src="item.thumb_url"
                            alt=""
                            loading="lazy"
                            class="size-12 rounded-md object-cover"
                        />
                        <div class="min-w-0 flex-1">
                            <p class="break-words">{{ item.name }}</p>
                            <p
                                class="flex items-center gap-2 text-sm text-muted-foreground"
                            >
                                {{ item.price.toLocaleString('ja-JP') }}円
                                <Badge v-if="item.is_sold_out" variant="outline"
                                    >品切れ</Badge
                                >
                            </p>
                        </div>
                        <div class="flex shrink-0 gap-2">
                            <Button variant="outline" size="sm" as-child>
                                <Link
                                    :href="edit(item.id)"
                                    :aria-label="`${item.name}を編集`"
                                    >編集</Link
                                >
                            </Button>
                            <DeleteButton
                                :action="destroy(item.id)"
                                title="商品を削除しますか?"
                                :description="`「${item.name}」を削除します。元に戻せません。`"
                                :label="`${item.name}を削除`"
                            />
                        </div>
                    </li>
                </ul>
                <p v-else class="text-sm text-muted-foreground">
                    商品がないため、サイトには表示されません。
                </p>
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle as="h2">カテゴリを追加</CardTitle>
            </CardHeader>
            <CardContent>
                <CategoryForm />
                <p class="mt-2 text-sm text-muted-foreground">
                    表示順は、数字の小さいものから並びます。
                </p>
            </CardContent>
        </Card>
    </div>
</template>
