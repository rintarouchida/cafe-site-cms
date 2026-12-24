<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { update } from '@/routes/admin/shop/hours';
import type { BusinessHour } from '@/types';

const props = defineProps<{ hours: BusinessHour[] }>();

const weekdays = ['日', '月', '火', '水', '木', '金', '土'];

const form = useForm({
    hours: props.hours.map((hour) => ({
        ...hour,
        open_time: hour.open_time ?? '',
        close_time: hour.close_time ?? '',
    })),
});

const errorFor = (index: number, field: 'open_time' | 'close_time') =>
    (form.errors as Record<string, string | undefined>)[
        `hours.${index}.${field}`
    ];

const save = () => form.submit(update(), { preserveScroll: true });
</script>

<template>
    <Card>
        <CardHeader><CardTitle as="h2">営業時間</CardTitle></CardHeader>
        <CardContent>
            <form class="grid gap-4" novalidate @submit.prevent="save">
                <fieldset
                    v-for="(hour, index) in form.hours"
                    :key="hour.weekday"
                    class="grid gap-2 border-b pb-4"
                >
                    <legend class="sr-only">
                        {{ weekdays[hour.weekday] }}曜日
                    </legend>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                        <span class="w-6 font-medium" aria-hidden="true">
                            {{ weekdays[hour.weekday] }}
                        </span>
                        <Label class="flex items-center gap-2">
                            <Checkbox v-model="hour.is_closed" />
                            休み
                        </Label>
                        <div
                            v-if="!hour.is_closed"
                            class="flex items-center gap-2"
                        >
                            <Input
                                v-model="hour.open_time"
                                type="time"
                                class="w-28"
                                aria-label="開店時刻"
                            />
                            <span aria-hidden="true">〜</span>
                            <Input
                                v-model="hour.close_time"
                                type="time"
                                class="w-28"
                                aria-label="閉店時刻"
                            />
                        </div>
                    </div>
                    <InputError :message="errorFor(index, 'open_time')" />
                    <InputError :message="errorFor(index, 'close_time')" />
                </fieldset>
                <InputError :message="form.errors.hours" />
                <Button
                    type="submit"
                    class="justify-self-start"
                    :disabled="form.processing"
                >
                    営業時間を保存
                </Button>
            </form>
        </CardContent>
    </Card>
</template>
