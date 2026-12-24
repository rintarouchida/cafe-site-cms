<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { resend } from '@/routes/admin/contacts/replies';
import type { ContactReply } from '@/types';

const props = defineProps<{ contactId: number; replies: ContactReply[] }>();

const target = ref<ContactReply | null>(null);
const sending = ref(false);

const send = () => {
    if (!target.value) {
        return;
    }

    router.visit(resend({ contact: props.contactId, reply: target.value.id }), {
        preserveScroll: true,
        onStart: () => (sending.value = true),
        onFinish: () => {
            sending.value = false;
            target.value = null;
        },
    });
};
</script>

<template>
    <section class="grid gap-3 border-t pt-6" aria-labelledby="replies">
        <h2 id="replies" class="font-semibold">返信の履歴</h2>
        <p v-if="!replies.length" class="text-sm">返信はまだありません。</p>
        <ul v-else class="grid gap-4">
            <li
                v-for="reply in replies"
                :key="reply.id"
                class="grid gap-2 rounded-md border p-4"
            >
                <p
                    class="flex flex-wrap items-center gap-2 text-sm text-muted-foreground"
                >
                    <Badge :variant="reply.sent ? 'outline' : 'destructive'">{{
                        !reply.sent
                            ? '未送信'
                            : $page.props.demo
                              ? '記録のみ(デモ)'
                              : '送信済み'
                    }}</Badge>
                    <span>{{ reply.date }}</span>
                    <span class="break-words">{{ reply.author_name }}</span>
                </p>
                <p class="font-medium break-words">{{ reply.subject }}</p>
                <p class="break-words whitespace-pre-line">{{ reply.body }}</p>
                <div v-if="!reply.sent">
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="target = reply"
                        >もう一度送る</Button
                    >
                </div>
            </li>
        </ul>

        <Dialog
            :open="target !== null"
            @update:open="(open) => !open && !sending && (target = null)"
        >
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>同じ内容をもう一度送りますか?</DialogTitle>
                    <DialogDescription>
                        通信が途切れた場合などは、前の返信がすでに届いていることがあります。その場合、お客様に同じメールが2通届きます。
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter class="gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        :disabled="sending"
                        @click="target = null"
                        >やめる</Button
                    >
                    <Button type="button" :disabled="sending" @click="send">{{
                        sending ? '送信しています…' : 'もう一度送信する'
                    }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </section>
</template>
