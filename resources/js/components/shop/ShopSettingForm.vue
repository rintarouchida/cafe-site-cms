<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { update } from '@/routes/admin/shop';
import type { ShopSetting } from '@/types';

const props = defineProps<{ shop: ShopSetting }>();

const form = useForm({
    ...props.shop,
    introduction: props.shop.introduction ?? '',
});

const save = () => form.submit(update(), { preserveScroll: true });
</script>

<template>
    <Card>
        <CardHeader><CardTitle as="h2">基本情報</CardTitle></CardHeader>
        <CardContent>
            <form class="grid gap-5" novalidate @submit.prevent="save">
                <div class="grid gap-2">
                    <Label for="name">店名</Label>
                    <Input id="name" v-model="form.name" maxlength="100" />
                    <InputError :message="form.errors.name" />
                </div>
                <div class="grid gap-2">
                    <Label for="introduction">紹介文(任意)</Label>
                    <textarea
                        id="introduction"
                        v-model="form.introduction"
                        rows="5"
                        maxlength="2000"
                        class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm"
                    />
                    <InputError :message="form.errors.introduction" />
                </div>
                <div class="grid gap-2">
                    <Label for="address">住所</Label>
                    <Input
                        id="address"
                        v-model="form.address"
                        maxlength="255"
                    />
                    <InputError :message="form.errors.address" />
                </div>
                <div class="grid gap-2">
                    <Label for="phone">電話番号</Label>
                    <Input
                        id="phone"
                        v-model="form.phone"
                        type="tel"
                        maxlength="20"
                    />
                    <InputError :message="form.errors.phone" />
                </div>
                <div class="grid gap-2">
                    <Label for="notification_email">
                        通知先メールアドレス
                    </Label>
                    <Input
                        id="notification_email"
                        v-model="form.notification_email"
                        type="email"
                        maxlength="255"
                        aria-describedby="notification_email_help"
                    />
                    <p
                        id="notification_email_help"
                        class="text-sm text-muted-foreground"
                    >
                        問い合わせのお知らせが届くアドレスです。サイトには表示されません。
                    </p>
                    <InputError :message="form.errors.notification_email" />
                </div>
                <Button
                    type="submit"
                    class="justify-self-start"
                    :disabled="form.processing"
                >
                    基本情報を保存
                </Button>
            </form>
        </CardContent>
    </Card>
</template>
