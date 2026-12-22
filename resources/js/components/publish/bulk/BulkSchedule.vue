<script setup lang="ts">
import { computed } from 'vue';

import DatePicker from '@/components/DatePicker.vue';
import TimeField from '@/components/TimeField.vue';
import { RadioGroup, RadioGroupItem } from '@/components/ui/radio-group';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import date from '@/date';
import { filled } from '@/lib/helpers';
import { orderedWeekdays } from '@/preferences';
import {
    BulkScheduleMode,
    type BulkScheduleModeValue,
    type BulkScheduleRule,
} from '@/types/bulk-post';
import type { ComposerAccount } from '@/types/post-composition';

const MAX_POSTS_PER_DAY = 12;

const props = defineProps<{
    timezone: string;
    /** Picked channels with no posting times, which the queue needs. */
    accountsWithoutQueue: ComposerAccount[];
    valid: boolean;
    disabled: boolean;
}>();

const mode = defineModel<BulkScheduleModeValue>('mode', { required: true });
const rule = defineModel<BulkScheduleRule>('rule', { required: true });

const spreads = computed(() => mode.value === BulkScheduleMode.Spread);
const timezoneLabel = computed(() => props.timezone.replaceAll('_', ' '));
const queueDisabled = computed((): boolean => {
    if (props.disabled) {
        return true;
    }

    return filled(props.accountsWithoutQueue);
});
const channelsWithoutQueue = computed(() =>
    props.accountsWithoutQueue
        .map((account) => account.display_label)
        .join(', '),
);
const severalPerDay = computed(() => rule.value.postsPerDay > 1);

const update = (patch: Partial<BulkScheduleRule>): void => {
    rule.value = { ...rule.value, ...patch };
};

const startDate = computed({
    get: (): string => rule.value.startDate,
    set: (value: string | null) => update({ startDate: value ?? '' }),
});
const postsPerDay = computed({
    get: (): string => String(rule.value.postsPerDay),
    set: (value: string) => update({ postsPerDay: Number(value) }),
});
const firstTime = computed({
    get: (): string => rule.value.firstTime,
    set: (value: string) => update({ firstTime: value }),
});
const lastTime = computed({
    get: (): string => rule.value.lastTime,
    set: (value: string) => update({ lastTime: value }),
});

const isPicked = (weekday: number): boolean =>
    rule.value.weekdays.includes(weekday);

const toggleWeekday = (weekday: number): void => {
    if (isPicked(weekday)) {
        update({
            weekdays: rule.value.weekdays.filter((day) => day !== weekday),
        });

        return;
    }

    update({ weekdays: [...rule.value.weekdays, weekday] });
};
</script>

<template>
    <div class="flex flex-col gap-5">
        <RadioGroup
            v-model="mode"
            :disabled="disabled"
            :aria-label="$t('bulk_posts.schedule.title')"
            class="flex flex-col gap-3"
        >
            <label class="flex cursor-pointer items-start gap-3 text-sm">
                <RadioGroupItem
                    :value="BulkScheduleMode.Spread"
                    class="mt-0.5"
                    data-testid="bulk-mode-spread"
                />
                <span class="flex flex-col gap-0.5">
                    <span class="font-medium">{{
                        $t('bulk_posts.schedule.spread')
                    }}</span>
                    <span class="text-muted-foreground">{{
                        $t('bulk_posts.schedule.spread_hint')
                    }}</span>
                </span>
            </label>
            <label
                class="flex cursor-pointer items-start gap-3 text-sm has-disabled:cursor-not-allowed"
            >
                <RadioGroupItem
                    :value="BulkScheduleMode.Queue"
                    :disabled="queueDisabled"
                    class="mt-0.5"
                    data-testid="bulk-mode-queue"
                />
                <span class="flex flex-col gap-0.5">
                    <span class="font-medium">{{
                        $t('bulk_posts.schedule.queue')
                    }}</span>
                    <span class="text-muted-foreground">{{
                        $t('bulk_posts.schedule.queue_hint')
                    }}</span>
                    <span
                        v-if="filled(accountsWithoutQueue)"
                        class="text-muted-foreground"
                        data-testid="bulk-queue-unavailable"
                        >{{
                            $t('bulk_posts.schedule.queue_unavailable', {
                                channels: channelsWithoutQueue,
                            })
                        }}</span
                    >
                </span>
            </label>
        </RadioGroup>

        <div v-if="spreads" class="flex flex-col gap-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col gap-1.5">
                    <label for="bulk-start-date" class="text-sm font-medium">{{
                        $t('bulk_posts.schedule.start')
                    }}</label>
                    <DatePicker
                        v-model="startDate"
                        name="bulk-start-date"
                        align="start"
                        :show-time="false"
                        :disabled="disabled"
                    />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="bulk-per-day" class="text-sm font-medium">{{
                        $t('bulk_posts.schedule.per_day')
                    }}</label>
                    <Select v-model="postsPerDay" :disabled="disabled">
                        <SelectTrigger
                            id="bulk-per-day"
                            class="w-full"
                            data-testid="bulk-per-day"
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="count in MAX_POSTS_PER_DAY"
                                :key="count"
                                :value="String(count)"
                                :data-testid="`bulk-per-day-${count}`"
                                >{{ count }}</SelectItem
                            >
                        </SelectContent>
                    </Select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="bulk-first-time" class="text-sm font-medium">{{
                        $t('bulk_posts.schedule.first_time')
                    }}</label>
                    <TimeField
                        id="bulk-first-time"
                        v-model="firstTime"
                        :disabled="disabled"
                        data-testid="bulk-first-time"
                    />
                </div>
                <div v-if="severalPerDay" class="flex flex-col gap-1.5">
                    <label for="bulk-last-time" class="text-sm font-medium">{{
                        $t('bulk_posts.schedule.last_time')
                    }}</label>
                    <TimeField
                        id="bulk-last-time"
                        v-model="lastTime"
                        :disabled="disabled"
                        :invalid="!valid"
                        data-testid="bulk-last-time"
                    />
                </div>
            </div>

            <fieldset class="flex flex-col gap-1.5" :disabled="disabled">
                <legend class="mb-1.5 text-sm font-medium">
                    {{ $t('bulk_posts.schedule.days') }}
                </legend>
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="weekday in orderedWeekdays()"
                        :key="weekday"
                        type="button"
                        :aria-pressed="isPicked(weekday)"
                        :data-testid="`bulk-weekday-${weekday}`"
                        class="h-8 cursor-pointer rounded-lg border border-border-strong px-3 text-sm font-medium text-muted-foreground outline-none focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring disabled:cursor-not-allowed disabled:opacity-50 aria-pressed:border-foreground aria-pressed:bg-secondary aria-pressed:text-foreground"
                        @click="toggleWeekday(weekday)"
                    >
                        {{ date.formatShortWeekday(weekday) }}
                    </button>
                </div>
            </fieldset>

            <p
                v-if="!valid"
                class="text-sm text-destructive-text"
                role="alert"
                data-testid="bulk-schedule-invalid"
            >
                {{ $t('bulk_posts.schedule.invalid') }}
            </p>
            <p v-else class="text-sm text-muted-foreground">
                {{
                    $t('bulk_posts.schedule.timezone', {
                        timezone: timezoneLabel,
                    })
                }}
            </p>
        </div>
    </div>
</template>
