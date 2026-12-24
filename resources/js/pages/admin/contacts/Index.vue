<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import ContactBadges from '@/components/ContactBadges.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import { Button } from '@/components/ui/button';
import { index, show } from '@/routes/admin/contacts';
import type {
    ContactStatus,
    ContactStatusOption,
    ContactSummary,
    Paginated,
} from '@/types';

defineOptions({
    layout: { breadcrumbs: [{ title: '問い合わせ', href: index() }] },
});

defineProps<{
    contacts: Paginated<ContactSummary>;
    status: ContactStatus | null;
    statuses: ContactStatusOption[];
}>();
</script>

<template>
    <Head title="問い合わせ" />

    <div class="grid max-w-4xl gap-6 p-4 md:p-6">
        <h1 class="text-xl font-semibold">問い合わせ</h1>

        <p v-if="$page.props.demo" class="text-sm">
            デモでは、見本と、あなたが送った問い合わせだけが表示されます。
        </p>

        <nav class="flex flex-wrap gap-2" aria-label="状況で絞り込む">
            <Button
                v-for="option in [
                    { value: null, label: 'すべて' },
                    ...statuses,
                ]"
                :key="option.label"
                :variant="status === option.value ? 'default' : 'outline'"
                size="sm"
                as-child
            >
                <Link
                    :href="
                        index({
                            query: option.value ? { status: option.value } : {},
                        })
                    "
                    :aria-current="status === option.value ? 'page' : undefined"
                    >{{ option.label }}</Link
                >
            </Button>
        </nav>

        <ul v-if="contacts.data.length" class="divide-y border-y">
            <li v-for="contact in contacts.data" :key="contact.id">
                <Link
                    :href="show(contact.id)"
                    class="block px-2 py-3 hover:bg-muted"
                >
                    <span class="font-medium break-words"
                        >{{ contact.name }} 様</span
                    >
                    <span
                        class="mt-1 flex flex-wrap items-center gap-2 text-sm text-muted-foreground"
                    >
                        <ContactBadges :contact="contact" />
                        <span>{{ contact.created_at }}</span>
                    </span>
                </Link>
            </li>
        </ul>
        <p v-else>
            {{
                status
                    ? 'この状況の問い合わせはありません。'
                    : '問い合わせはまだありません。'
            }}
        </p>
        <PaginationLinks :page="contacts" />
    </div>
</template>
