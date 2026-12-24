<script setup lang="ts">
import { Badge } from '@/components/ui/badge';

defineProps<{ status: 'draft' | 'published' }>();
</script>

<template>
    <Badge :variant="status === 'published' ? 'default' : 'outline'">{{
        status === 'published' ? '公開中' : '下書き'
    }}</Badge>
</template>
