<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store, update } from '@/routes/admin/users';
import type { User } from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: 'スタッフ', href: index() }] },
});

const props = defineProps<{
    user: User | null;
    roles: { value: User['role']; label: string }[];
    canChangeRole: boolean;
}>();

const title = props.user ? 'スタッフを編集' : 'スタッフを追加';

const form = useForm({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    role: props.user?.role ?? 'staff',
});

const save = () => form.submit(props.user ? update(props.user.id) : store());
</script>

<template>
    <Head :title="title" />

    <form
        class="grid max-w-2xl gap-5 p-4 md:p-6"
        novalidate
        @submit.prevent="save"
    >
        <h1 class="text-xl font-semibold">{{ title }}</h1>
        <div class="grid gap-2">
            <Label for="name">名前</Label>
            <Input
                id="name"
                v-model="form.name"
                maxlength="50"
                autocomplete="off"
            />
            <InputError :message="form.errors.name" />
        </div>
        <div class="grid gap-2">
            <Label for="email">メールアドレス</Label>
            <Input
                id="email"
                v-model="form.email"
                type="email"
                maxlength="255"
                autocomplete="off"
            />
            <p v-if="!user" class="text-sm text-muted-foreground">
                このアドレスに、パスワード設定用のメールを送ります。
            </p>
            <InputError :message="form.errors.email" />
        </div>
        <fieldset class="grid gap-2" :disabled="!canChangeRole">
            <legend class="mb-2 text-sm font-medium">権限</legend>
            <label
                v-for="role in roles"
                :key="role.value"
                class="flex items-center gap-2"
            >
                <input
                    v-model="form.role"
                    type="radio"
                    name="role"
                    :value="role.value"
                />
                {{ role.label }}
            </label>
            <p class="text-sm text-muted-foreground">
                {{
                    canChangeRole
                        ? '管理者は、店舗情報とスタッフの管理、問い合わせの削除もできます。'
                        : '自分の権限は変更できません。'
                }}
            </p>
            <InputError :message="form.errors.role" />
        </fieldset>
        <div class="flex gap-3">
            <Button type="submit" :disabled="form.processing">保存する</Button>
            <Button variant="outline" as-child>
                <Link :href="index()">戻る</Link>
            </Button>
        </div>
    </form>
</template>
