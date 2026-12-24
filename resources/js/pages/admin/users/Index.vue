<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import DeleteButton from '@/components/DeleteButton.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { create, destroy, edit, index } from '@/routes/admin/users';
import type { Paginated, User } from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: 'スタッフ', href: index() }] },
});

defineProps<{
    users: Paginated<User & { role_label: string; can_delete: boolean }>;
    invitationFailed: string | null;
    loginUrl: string;
}>();
</script>

<template>
    <Head title="スタッフ" />

    <div class="grid max-w-4xl gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold">スタッフ</h1>
            <Button v-if="!$page.props.demo" as-child
                ><Link :href="create()">スタッフを追加</Link></Button
            >
        </div>

        <p v-if="$page.props.demo" class="text-sm">
            デモでは、スタッフの追加、編集、削除はできません。
        </p>

        <Alert v-if="invitationFailed" variant="destructive">
            <AlertTitle class="line-clamp-none"
                >{{
                    invitationFailed
                }}さんを追加しましたが、メールを送れませんでした</AlertTitle
            >
            <AlertDescription>
                <p>
                    メールアドレスが正しいか確認してください。正しい場合は、少し時間をおいて、ご本人にログイン画面の「パスワードを忘れた方」から設定用のメールを受け取ってもらってください。
                </p>
                <p class="break-all">ログイン画面:{{ loginUrl }}</p>
            </AlertDescription>
        </Alert>

        <ul class="divide-y border-y">
            <li
                v-for="user in users.data"
                :key="user.id"
                class="flex flex-wrap items-center justify-between gap-3 py-3"
            >
                <div class="min-w-0 flex-1 basis-60">
                    <p class="flex flex-wrap items-center gap-2">
                        <span class="font-medium break-words">{{
                            user.name
                        }}</span>
                        <Badge
                            :variant="
                                user.role === 'admin' ? 'default' : 'outline'
                            "
                            >{{ user.role_label }}</Badge
                        >
                        <span
                            v-if="!user.can_delete"
                            class="text-sm text-muted-foreground"
                            >(自分)</span
                        >
                    </p>
                    <p class="mt-1 text-sm break-all text-muted-foreground">
                        {{ user.email }}
                    </p>
                </div>
                <div v-if="!$page.props.demo" class="flex gap-2">
                    <Button variant="outline" size="sm" as-child>
                        <Link
                            :href="edit(user.id)"
                            :aria-label="`${user.name}を編集`"
                            >編集</Link
                        >
                    </Button>
                    <DeleteButton
                        v-if="user.can_delete"
                        :action="destroy(user.id)"
                        title="スタッフを削除しますか?"
                        :description="`${user.name}さんは管理画面に入れなくなります。書いたお知らせは残ります。`"
                        :label="`${user.name}を削除`"
                    />
                </div>
            </li>
        </ul>
        <PaginationLinks :page="users" />
    </div>
</template>
