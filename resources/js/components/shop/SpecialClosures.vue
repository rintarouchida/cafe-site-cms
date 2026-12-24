<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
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
import { destroy, store } from '@/routes/admin/shop/closures';
import type { SpecialClosure } from '@/types';

defineProps<{
    closures: SpecialClosure[];
    today: string;
}>();

const form = useForm({ date: '', reason: '' });

const add = () =>
    form.submit(store(), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });

const target = ref<SpecialClosure | null>(null);
const deleting = ref(false);

const remove = () => {
    if (!target.value) {
        return;
    }

    router.visit(destroy(target.value.id), {
        preserveScroll: true,
        onStart: () => (deleting.value = true),
        onFinish: () => {
            deleting.value = false;
            target.value = null;
        },
    });
};
</script>

<template>
    <Card>
        <CardHeader><CardTitle as="h2">臨時休業日</CardTitle></CardHeader>
        <CardContent class="grid gap-6">
            <p class="text-sm text-muted-foreground">
                曜日ごとの営業時間より優先して、サイトに「臨時休業」と表示します。
            </p>

            <ul v-if="closures.length" class="divide-y border-y">
                <li
                    v-for="closure in closures"
                    :key="closure.id"
                    class="flex items-center justify-between gap-4 py-2"
                >
                    <div class="min-w-0">
                        <p>{{ closure.date }}</p>
                        <p
                            v-if="closure.reason"
                            class="text-sm break-words text-muted-foreground"
                        >
                            {{ closure.reason }}
                        </p>
                    </div>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        :aria-label="`${closure.date}の臨時休業を削除`"
                        @click="target = closure"
                    >
                        削除
                    </Button>
                </li>
            </ul>
            <p v-else class="text-sm">今日以降の臨時休業日はありません。</p>

            <form class="grid gap-4" novalidate @submit.prevent="add">
                <div class="grid gap-2">
                    <Label for="date">休業日</Label>
                    <Input
                        id="date"
                        v-model="form.date"
                        type="date"
                        :min="today"
                        class="w-44"
                    />
                    <InputError :message="form.errors.date" />
                </div>
                <div class="grid gap-2">
                    <Label for="reason">理由(任意・サイトには出ません)</Label>
                    <Input id="reason" v-model="form.reason" maxlength="100" />
                    <InputError :message="form.errors.reason" />
                </div>
                <Button
                    type="submit"
                    class="justify-self-start"
                    :disabled="form.processing"
                >
                    臨時休業日を追加
                </Button>
            </form>
        </CardContent>
    </Card>

    <Dialog
        :open="target !== null"
        @update:open="(open) => !open && (target = null)"
    >
        <DialogContent>
            <DialogHeader>
                <DialogTitle>臨時休業日を削除しますか?</DialogTitle>
                <DialogDescription>
                    {{ target?.date }}の臨時休業を取り消します。
                </DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2">
                <Button type="button" variant="outline" @click="target = null">
                    やめる
                </Button>
                <Button
                    type="button"
                    variant="destructive"
                    :disabled="deleting"
                    @click="remove"
                >
                    削除する
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
