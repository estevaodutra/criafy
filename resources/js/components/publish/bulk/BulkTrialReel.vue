<script setup lang="ts">
import { computed } from 'vue';

import { RadioGroup, RadioGroupItem } from '@/components/ui/radio-group';
import { filled } from '@/lib/helpers';
import { TrialReel, type TrialReelValue } from '@/types/bulk-post';

const OPTIONS: {
    value: TrialReelValue;
    labelKey: string;
    hintKey: string | null;
    testId: string;
}[] = [
    {
        value: TrialReel.Off,
        labelKey: 'posts.form.instagram.trial_reel.off',
        hintKey: null,
        testId: 'bulk-trial-reel-off',
    },
    {
        value: TrialReel.Auto,
        labelKey: 'posts.form.instagram.trial_reel.auto',
        hintKey: 'posts.form.instagram.trial_reel.auto_hint',
        testId: 'bulk-trial-reel-auto',
    },
    {
        value: TrialReel.Manual,
        labelKey: 'posts.form.instagram.trial_reel.manual',
        hintKey: 'posts.form.instagram.trial_reel.manual_hint',
        testId: 'bulk-trial-reel-manual',
    },
];

const props = defineProps<{
    /** Null while the picked Instagram channels differ. */
    value: TrialReelValue | null;
    disabled: boolean;
}>();

const emit = defineEmits<{ 'update:value': [value: TrialReelValue] }>();

const isOn = computed(() => filled(props.value));

const pick = (value: unknown): void => {
    const option = OPTIONS.find((candidate) => candidate.value === value);

    if (filled(option)) {
        emit('update:value', option.value);
    }
};
</script>

<template>
    <div class="flex flex-col gap-3">
        <RadioGroup
            :model-value="value"
            :disabled="disabled"
            :aria-label="$t('posts.form.instagram.trial_reel.label')"
            class="flex flex-col gap-3"
            data-testid="bulk-trial-reel"
            @update:model-value="pick"
        >
            <label
                v-for="option in OPTIONS"
                :key="option.value"
                class="flex cursor-pointer items-start gap-3 text-sm has-disabled:cursor-not-allowed"
            >
                <RadioGroupItem
                    :value="option.value"
                    class="mt-0.5"
                    :data-testid="option.testId"
                />
                <span class="flex flex-col gap-0.5">
                    <span class="font-medium">{{ $t(option.labelKey) }}</span>
                    <span v-if="option.hintKey" class="text-muted-foreground">{{
                        $t(option.hintKey)
                    }}</span>
                </span>
            </label>
        </RadioGroup>
        <p
            v-if="isOn"
            class="rounded-md bg-warning/15 px-3 py-2 text-sm"
            data-testid="bulk-trial-reel-check"
        >
            {{ $t('posts.form.instagram.trial_reel.check_body') }}
        </p>
    </div>
</template>
