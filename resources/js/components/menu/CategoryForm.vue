<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { useId } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store, update } from '@/routes/admin/menu/categories';

const props = defineProps<{
    category?: { id: number; name: string; sort_order: number };
}>();
const emit = defineEmits<{ saved: [] }>();

const id = useId();
const form = useForm({
    name: props.category?.name ?? '',
    sort_order: props.category?.sort_order ?? 0,
});

const save = () =>
    form.submit(props.category ? update(props.category.id) : store(), {
        preserveScroll: true,
        onSuccess: () => {
            if (!props.category) {
                form.reset();
            }

            emit('saved');
        },
    });
</script>

<template>
    <form
        class="flex flex-wrap items-start gap-3"
        novalidate
        @submit.prevent="save"
    >
        <div class="grid min-w-48 flex-1 gap-2">
            <Label :for="`${id}-name`">カテゴリ名</Label>
            <Input :id="`${id}-name`" v-model="form.name" maxlength="50" />
            <InputError :message="form.errors.name" />
        </div>
        <div class="grid w-24 gap-2">
            <Label :for="`${id}-order`">表示順</Label>
            <Input
                :id="`${id}-order`"
                v-model="form.sort_order"
                type="number"
                min="0"
                max="9999"
            />
            <InputError :message="form.errors.sort_order" />
        </div>
        <Button type="submit" class="mt-5.5" :disabled="form.processing">
            {{ category ? '保存' : '追加' }}
        </Button>
    </form>
</template>
