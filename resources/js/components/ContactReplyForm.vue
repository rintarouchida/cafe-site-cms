<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store } from '@/routes/admin/contacts/replies';
import type { ContactReplyDraft } from '@/types';

const props = defineProps<{
    contactId: number;
    to: string;
    draft: ContactReplyDraft;
}>();

const confirming = ref(false);
const form = useForm({
    subject: props.draft.subject,
    body: props.draft.body,
});

const send = () =>
    form
        // 送信のたびに画面から新しい値が届く。同じ値の2回目はサーバーが受け付けない
        .transform((data) => ({ ...data, submission_token: props.draft.token }))
        .submit(store(props.contactId), {
            preserveScroll: true,
            onSuccess: () => form.reset(),
            onFinish: () => (confirming.value = false),
        });
</script>

<template>
    <form class="grid gap-4" novalidate @submit.prevent="confirming = true">
        <h2 class="font-semibold">返信を書く</h2>
        <div class="grid gap-2">
            <Label for="reply_subject">件名</Label>
            <Input id="reply_subject" v-model="form.subject" maxlength="200" />
            <InputError :message="form.errors.subject" />
        </div>
        <div class="grid gap-2">
            <Label for="reply_body">本文</Label>
            <textarea
                id="reply_body"
                v-model="form.body"
                rows="8"
                maxlength="5000"
                class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm"
            />
            <p class="text-sm text-muted-foreground">
                <template v-if="$page.props.demo"
                    >デモのため、メールは送信されません。</template
                >
                末尾に、店名、住所、電話番号が自動で付きます。
            </p>
            <InputError :message="form.errors.body" />
        </div>
        <div>
            <Button type="submit">内容を確認する</Button>
        </div>

        <Dialog
            :open="confirming"
            @update:open="(open) => !form.processing && (confirming = open)"
        >
            <DialogContent class="max-h-[90svh] overflow-y-auto">
                <DialogHeader>
                    <DialogTitle>この内容で送信しますか?</DialogTitle>
                    <DialogDescription class="break-all"
                        >宛先:{{ to }}</DialogDescription
                    >
                </DialogHeader>
                <div class="grid min-w-0 gap-3 rounded-md border p-4 text-sm">
                    <p class="font-medium break-words">{{ form.subject }}</p>
                    <p class="break-words whitespace-pre-line">
                        {{ `${form.body}\n\n${draft.signature}` }}
                    </p>
                </div>
                <DialogFooter class="gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        :disabled="form.processing"
                        @click="confirming = false"
                        >修正する</Button
                    >
                    <Button
                        type="button"
                        :disabled="form.processing"
                        @click="send"
                        >{{
                            form.processing ? '送信しています…' : '送信する'
                        }}</Button
                    >
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </form>
</template>
