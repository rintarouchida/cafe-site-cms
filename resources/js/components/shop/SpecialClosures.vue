<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import DeleteButton from '@/components/DeleteButton.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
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
                    <DeleteButton
                        :action="destroy(closure.id)"
                        title="臨時休業日を削除しますか?"
                        :description="`${closure.date}の臨時休業を取り消します。`"
                        :label="`${closure.date}の臨時休業を削除`"
                    />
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
</template>
