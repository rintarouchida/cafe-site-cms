<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import type { PostVisibility } from '@/types';

defineProps<{ visibility: PostVisibility }>();

const labels = {
    draft: '下書き',
    scheduled: '予約中',
    published: '公開中',
} as const;
const variants = {
    draft: 'outline',
    scheduled: 'secondary',
    published: 'default',
} as const;
</script>

<template>
    <Badge :variant="variants[visibility]">{{ labels[visibility] }}</Badge>
</template>
