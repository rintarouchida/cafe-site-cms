<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login as demoLogin } from '@/routes/demo';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'ログイン',
        description: '店舗の管理画面に入ります',
    },
});

defineProps<{
    status?: string;
}>();

const demoRoles = [
    { value: 'admin', label: '管理者', note: 'すべての画面を使えます。' },
    {
        value: 'staff',
        label: 'スタッフ',
        note: '店舗情報とスタッフの管理、問い合わせの削除はできません。',
    },
] as const;
</script>

<template>
    <Head title="ログイン" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-green-600"
    >
        {{ status }}
    </div>

    <div v-if="$page.props.demo" class="grid gap-4">
        <p class="text-sm">
            架空の店舗のデモです。登録も入力もなしで、管理画面を試せます。編集した内容は毎日、初期状態に戻ります。
        </p>
        <Form
            v-for="role in demoRoles"
            :key="role.value"
            v-bind="demoLogin.form(role.value)"
            v-slot="{ processing }"
            class="grid gap-1"
        >
            <Button type="submit" :disabled="processing"
                >{{ role.label }}として試す</Button
            >
            <p class="text-sm text-muted-foreground">{{ role.note }}</p>
        </Form>
    </div>

    <Form
        v-else
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="email">メールアドレス</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label for="password">パスワード</Label>
                    <TextLink :href="request()" class="text-sm" :tabindex="5">
                        パスワードを忘れた方
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <Label for="remember" class="flex items-center space-x-3">
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>ログインしたままにする</span>
                </Label>
            </div>

            <Button
                type="submit"
                class="mt-4 w-full"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                ログインする
            </Button>
        </div>
    </Form>
</template>
