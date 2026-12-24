<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import type { ContactSummary } from '@/types';

defineProps<{ contact: ContactSummary }>();

const variants = {
    new: 'default',
    in_progress: 'secondary',
    done: 'outline',
} as const;
</script>

<template>
    <Badge :variant="variants[contact.status]">{{
        contact.status_label
    }}</Badge>
    <Badge v-if="!contact.notified" variant="destructive"
        >店舗への通知メール未送信</Badge
    >
    <Badge v-if="!contact.auto_replied" variant="destructive"
        >自動返信メール未送信</Badge
    >
</template>
