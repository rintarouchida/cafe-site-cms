<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import type { Paginated } from '@/types';

defineProps<{ page: Paginated<unknown> }>();
</script>

<template>
    <nav
        v-if="page.last_page > 1"
        class="flex items-center justify-center gap-4"
        aria-label="ページの切り替え"
    >
        <Button v-if="page.prev_page_url" variant="outline" size="sm" as-child>
            <Link :href="page.prev_page_url">前へ</Link>
        </Button>
        <span class="text-sm">
            {{ page.current_page }} / {{ page.last_page }}ページ
        </span>
        <Button v-if="page.next_page_url" variant="outline" size="sm" as-child>
            <Link :href="page.next_page_url">次へ</Link>
        </Button>
    </nav>
</template>
