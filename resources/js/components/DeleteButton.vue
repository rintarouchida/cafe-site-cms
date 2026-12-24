<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

const props = withDefaults(
    defineProps<{
        action: { url: string; method: 'delete' };
        title: string;
        description: string;
        /** 読み上げ用。何を削除するボタンかを伝える */
        label: string;
        text?: string;
        confirmText?: string;
    }>(),
    { text: '削除', confirmText: '削除する' },
);

const open = ref(false);
const deleting = ref(false);

const remove = () =>
    router.visit(props.action, {
        preserveScroll: true,
        onStart: () => (deleting.value = true),
        onFinish: () => {
            deleting.value = false;
            open.value = false;
        },
    });
</script>

<template>
    <Button
        type="button"
        variant="outline"
        size="sm"
        :aria-label="label"
        @click="open = true"
    >
        {{ text }}
    </Button>

    <Dialog v-model:open="open">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>{{ title }}</DialogTitle>
                <DialogDescription>{{ description }}</DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2">
                <Button type="button" variant="outline" @click="open = false">
                    やめる
                </Button>
                <Button
                    type="button"
                    variant="destructive"
                    :disabled="deleting"
                    @click="remove"
                >
                    {{ confirmText }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
