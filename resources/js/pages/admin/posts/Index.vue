<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import DeleteButton from '@/components/DeleteButton.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { create, destroy, edit, index } from '@/routes/admin/posts';
import { show } from '@/routes/news';
import type { Paginated } from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: 'お知らせ', href: index() }] },
});

defineProps<{
    posts: Paginated<{
        id: number;
        title: string;
        slug: string;
        status: 'draft' | 'published';
        published_at: string | null;
    }>;
}>();
</script>

<template>
    <Head title="お知らせ" />

    <div class="grid max-w-4xl gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold">お知らせ</h1>
            <Button as-child
                ><Link :href="create()">お知らせを追加</Link></Button
            >
        </div>

        <ul v-if="posts.data.length" class="divide-y border-y">
            <li
                v-for="post in posts.data"
                :key="post.id"
                class="flex flex-wrap items-center justify-between gap-3 py-3"
            >
                <div class="min-w-0 flex-1 basis-60">
                    <p class="font-medium break-words">{{ post.title }}</p>
                    <p
                        class="mt-1 flex flex-wrap items-center gap-2 text-sm text-muted-foreground"
                    >
                        <Badge
                            :variant="
                                post.status === 'published'
                                    ? 'default'
                                    : 'outline'
                            "
                        >
                            {{
                                post.status === 'published'
                                    ? '公開中'
                                    : '下書き'
                            }}
                        </Badge>
                        <span v-if="post.published_at">
                            公開日 {{ post.published_at }}
                        </span>
                    </p>
                </div>
                <div class="flex gap-2">
                    <Button
                        v-if="post.status === 'published'"
                        variant="outline"
                        size="sm"
                        as-child
                    >
                        <a
                            :href="show.url(post.slug)"
                            target="_blank"
                            rel="noopener"
                            :aria-label="`${post.title}をサイトで見る(新しいタブ)`"
                            >サイトで見る</a
                        >
                    </Button>
                    <Button variant="outline" size="sm" as-child>
                        <Link
                            :href="edit(post.id)"
                            :aria-label="`${post.title}を編集`"
                            >編集</Link
                        >
                    </Button>
                    <DeleteButton
                        :action="destroy(post.id)"
                        title="お知らせを削除しますか?"
                        :description="`「${post.title}」を削除します。元に戻せません。`"
                        :label="`${post.title}を削除`"
                    />
                </div>
            </li>
        </ul>
        <p v-else>お知らせはまだありません。</p>
        <PaginationLinks :page="posts" />
    </div>
</template>
