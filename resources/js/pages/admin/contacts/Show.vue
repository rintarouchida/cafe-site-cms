<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import ContactBadges from '@/components/ContactBadges.vue';
import ContactReplies from '@/components/ContactReplies.vue';
import ContactReplyForm from '@/components/ContactReplyForm.vue';
import DeleteButton from '@/components/DeleteButton.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { destroy, index, update } from '@/routes/admin/contacts';
import type {
    ContactReply,
    ContactReplyDraft,
    ContactStatusOption,
    ContactSummary,
} from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: '問い合わせ', href: index() }] },
});

const props = defineProps<{
    contact: ContactSummary & {
        email: string;
        phone: string | null;
        body: string;
        completed_at: string | null;
    };
    statuses: ContactStatusOption[];
    replies: ContactReply[];
    replyDraft: ContactReplyDraft;
    canDelete: boolean;
}>();

const form = useForm({ status: props.contact.status });

// 返信すると状況が変わるため、選択もそろえる
watch(
    () => props.contact.status,
    (status) => {
        form.defaults({ status });
        form.reset();
    },
);
</script>

<template>
    <Head title="問い合わせの詳細" />

    <div class="grid max-w-3xl gap-8 p-4 md:p-6">
        <div class="grid gap-2">
            <h1 class="text-xl font-semibold break-words">
                {{ contact.name }} 様からの問い合わせ
            </h1>
            <p class="flex flex-wrap items-center gap-2 text-sm">
                <ContactBadges :contact="contact" />
            </p>
        </div>

        <dl class="grid gap-4">
            <div>
                <dt class="text-sm text-muted-foreground">受付日時</dt>
                <dd>{{ contact.created_at }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted-foreground">メールアドレス</dt>
                <dd>
                    <a
                        :href="`mailto:${encodeURIComponent(contact.email)}`"
                        class="break-all underline"
                        >{{ contact.email }}</a
                    >
                    <p class="text-sm text-muted-foreground">
                        押すと、お使いのメールソフトが開きます。そこからの返信は、下の履歴には残りません。
                    </p>
                </dd>
            </div>
            <div>
                <dt class="text-sm text-muted-foreground">電話番号</dt>
                <dd>{{ contact.phone ?? '(入力なし)' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted-foreground">内容</dt>
                <dd
                    class="mt-1 rounded-md border p-4 break-words whitespace-pre-line"
                >
                    {{ contact.body }}
                </dd>
            </div>
        </dl>

        <ContactReplies :contact-id="contact.id" :replies="replies" />
        <ContactReplyForm
            :contact-id="contact.id"
            :to="contact.email"
            :draft="replyDraft"
        />

        <form
            class="grid gap-3 border-t pt-6"
            @submit.prevent="
                form.submit(update(contact.id), { preserveScroll: true })
            "
        >
            <fieldset class="grid gap-2">
                <legend class="mb-2 font-medium">対応の状況</legend>
                <label
                    v-for="option in statuses"
                    :key="option.value"
                    class="flex items-center gap-2"
                >
                    <input
                        v-model="form.status"
                        type="radio"
                        name="status"
                        :value="option.value"
                    />
                    {{ option.label }}
                </label>
            </fieldset>
            <InputError :message="form.errors.status" />
            <p class="text-sm text-muted-foreground">
                <template v-if="contact.completed_at"
                    >{{ contact.completed_at }}に完了しました。</template
                >
                完了から1年を過ぎると、自動で削除されます。
            </p>
            <div>
                <Button type="submit" :disabled="form.processing"
                    >状況を保存する</Button
                >
            </div>
        </form>

        <div class="flex flex-wrap gap-3 border-t pt-6">
            <Button variant="outline" size="sm" as-child>
                <Link :href="index()">一覧へ戻る</Link>
            </Button>
            <DeleteButton
                v-if="canDelete"
                :action="destroy(contact.id)"
                title="問い合わせを削除しますか?"
                :description="`${contact.name}様からの問い合わせと、返信の履歴を削除します。元に戻せません。`"
                label="この問い合わせを削除"
            />
        </div>
    </div>
</template>
