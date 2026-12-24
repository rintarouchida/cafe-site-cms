<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import ContactBadges from '@/components/ContactBadges.vue';
import PostStatusBadge from '@/components/PostStatusBadge.vue';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes/admin';
import { index as contactsIndex, show } from '@/routes/admin/contacts';
import { edit, index as postsIndex } from '@/routes/admin/posts';
import type { ContactSummary, PostSummary } from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: 'ホーム', href: dashboard() }] },
});

defineProps<{
    newContactCount: number;
    contacts: ContactSummary[];
    posts: PostSummary[];
}>();
</script>

<template>
    <Head title="ホーム" />

    <div class="grid max-w-5xl gap-6 p-4 md:p-6">
        <h1 class="text-xl font-semibold">ホーム</h1>

        <section
            class="flex flex-wrap items-center justify-between gap-4 rounded-xl border bg-card p-5"
            aria-labelledby="new-contacts"
        >
            <div>
                <h2 id="new-contacts" class="text-sm text-muted-foreground">
                    未対応の問い合わせ
                </h2>
                <p class="mt-1 text-3xl font-semibold">
                    {{ newContactCount
                    }}<span class="ml-1 text-base font-normal">件</span>
                </p>
            </div>
            <Button v-if="newContactCount" as-child>
                <Link :href="contactsIndex({ query: { status: 'new' } })"
                    >未対応を確認する</Link
                >
            </Button>
        </section>

        <div class="grid items-start gap-6 lg:grid-cols-2">
            <section
                class="min-w-0 rounded-xl border bg-card p-5"
                aria-labelledby="latest-contacts"
            >
                <div class="flex items-center justify-between gap-3">
                    <h2 id="latest-contacts" class="font-semibold">
                        最新の問い合わせ
                    </h2>
                    <Link
                        :href="contactsIndex()"
                        class="py-1 text-sm underline"
                        aria-label="問い合わせをすべて見る"
                        >すべて見る</Link
                    >
                </div>
                <ul v-if="contacts.length" class="mt-3 divide-y border-t">
                    <li v-for="contact in contacts" :key="contact.id">
                        <Link
                            :href="show(contact.id)"
                            class="block py-3 hover:bg-muted"
                        >
                            <span class="font-medium break-words"
                                >{{ contact.name }} 様</span
                            >
                            <span
                                class="mt-1 flex flex-wrap items-center gap-2 text-sm text-muted-foreground"
                            >
                                <ContactBadges :contact="contact" />
                                <span>{{ contact.created_at }}</span>
                            </span>
                        </Link>
                    </li>
                </ul>
                <p v-else class="mt-3">問い合わせはまだありません。</p>
            </section>

            <section
                class="min-w-0 rounded-xl border bg-card p-5"
                aria-labelledby="latest-posts"
            >
                <div class="flex items-center justify-between gap-3">
                    <h2 id="latest-posts" class="font-semibold">
                        最近のお知らせ
                    </h2>
                    <Link
                        :href="postsIndex()"
                        class="py-1 text-sm underline"
                        aria-label="お知らせをすべて見る"
                        >すべて見る</Link
                    >
                </div>
                <ul v-if="posts.length" class="mt-3 divide-y border-t">
                    <li v-for="post in posts" :key="post.id">
                        <Link
                            :href="edit(post.id)"
                            class="block py-3 hover:bg-muted"
                        >
                            <span class="font-medium break-words">{{
                                post.title
                            }}</span>
                            <span
                                class="mt-1 flex flex-wrap items-center gap-2 text-sm text-muted-foreground"
                            >
                                <PostStatusBadge
                                    :visibility="post.visibility"
                                />
                                <span v-if="post.visibility === 'scheduled'"
                                    >公開予定 {{ post.published_at }}</span
                                >
                            </span>
                        </Link>
                    </li>
                </ul>
                <p v-else class="mt-3">お知らせはまだありません。</p>
            </section>
        </div>
    </div>
</template>
