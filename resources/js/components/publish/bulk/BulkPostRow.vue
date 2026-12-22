<script setup lang="ts">
import {
    IconAlertTriangle,
    IconArrowDown,
    IconArrowUp,
    IconCircleCheck,
    IconFileTypePdf,
    IconLoader2,
    IconX,
} from '@tabler/icons-vue';
import { computed } from 'vue';

import VideoStill from '@/components/media/VideoStill.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import type { BulkMediaIssue } from '@/composables/publish/useBulkPosts';
import { mediaWarningParams } from '@/composables/useMedia';
import date from '@/date';
import { filled } from '@/lib/helpers';
import { isImage, isVideo } from '@/lib/mediaType';
import { type BulkPost, BulkPostState } from '@/types/bulk-post';

const props = defineProps<{
    post: BulkPost;
    position: number;
    first: boolean;
    last: boolean;
    /** The instant it goes out; null for the queue or an incomplete schedule. */
    time: string | null;
    timezone: string;
    /** Networks that take the title; empty hides the field. */
    titleNetworks: string[];
    issues: BulkMediaIssue[];
    disabled: boolean;
}>();

const emit = defineEmits<{
    move: [offset: 1 | -1];
    remove: [];
}>();

const title = defineModel<string>('title', { required: true });
const content = defineModel<string>('content', { required: true });

const saved = computed(() => props.post.state === BulkPostState.Saved);
const saving = computed(() => props.post.state === BulkPostState.Saving);
const locked = computed((): boolean => {
    if (saved.value) {
        return true;
    }

    return props.disabled;
});
const cannotMoveUp = computed((): boolean => {
    if (props.first) {
        return true;
    }

    return locked.value;
});
const cannotMoveDown = computed((): boolean => {
    if (props.last) {
        return true;
    }

    return locked.value;
});

const shownTime = computed((): string | null => {
    if (saved.value) {
        return props.post.savedFor;
    }

    return props.time;
});
const timeLabel = computed((): string => {
    if (!filled(shownTime.value)) {
        return '';
    }

    return date.formatMonthDayTimeInTimezone(shownTime.value, props.timezone);
});

const networks = computed(() => props.titleNetworks.join(', '));
const titleId = computed(() => `bulk-post-title-${props.post.key}`);
const contentId = computed(() => `bulk-post-content-${props.post.key}`);

const moveUp = (): void => emit('move', -1);
const moveDown = (): void => emit('move', 1);
const remove = (): void => emit('remove');
</script>

<template>
    <li
        class="flex flex-col gap-4 rounded-xl border border-border bg-card p-4 sm:flex-row"
        :data-state="post.state"
        data-testid="bulk-post"
    >
        <div class="flex shrink-0 gap-3 sm:w-32 sm:flex-col">
            <div
                class="flex size-24 items-center justify-center overflow-hidden rounded-lg bg-secondary sm:size-32"
            >
                <VideoStill
                    v-if="isVideo(post.item)"
                    :item="post.item"
                    class="size-full object-cover"
                />
                <img
                    v-else-if="isImage(post.item)"
                    :src="post.item.url"
                    alt=""
                    loading="lazy"
                    class="size-full object-cover"
                />
                <IconFileTypePdf v-else class="size-8 text-muted-foreground" />
            </div>
            <p
                v-if="filled(timeLabel)"
                class="text-sm font-medium text-foreground"
                data-testid="bulk-post-time"
            >
                {{ timeLabel }}
            </p>
        </div>

        <div class="flex min-w-0 flex-1 flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
                <p class="flex min-w-0 items-center gap-2 text-sm">
                    <span class="font-medium text-foreground">{{
                        position
                    }}</span>
                    <span class="truncate text-muted-foreground">{{
                        post.item.original_filename
                    }}</span>
                </p>
                <p
                    v-if="saved"
                    class="flex shrink-0 items-center gap-1 text-sm font-medium text-foreground"
                    data-testid="bulk-post-saved"
                >
                    <IconCircleCheck class="size-4" />
                    {{ $t('bulk_posts.post.saved') }}
                </p>
                <IconLoader2
                    v-else-if="saving"
                    class="size-4 shrink-0 animate-spin text-muted-foreground"
                />
                <div v-else class="flex shrink-0 items-center gap-1">
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        :aria-label="$t('bulk_posts.post.move_up')"
                        :disabled="cannotMoveUp"
                        data-testid="bulk-post-move-up"
                        @click="moveUp"
                    >
                        <IconArrowUp class="size-4" />
                    </Button>
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        :aria-label="$t('bulk_posts.post.move_down')"
                        :disabled="cannotMoveDown"
                        data-testid="bulk-post-move-down"
                        @click="moveDown"
                    >
                        <IconArrowDown class="size-4" />
                    </Button>
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        :aria-label="$t('bulk_posts.post.remove')"
                        :disabled="locked"
                        data-testid="bulk-post-remove"
                        @click="remove"
                    >
                        <IconX class="size-4" />
                    </Button>
                </div>
            </div>

            <div v-if="filled(titleNetworks)" class="flex flex-col gap-1.5">
                <label :for="titleId" class="text-sm font-medium">
                    {{ $t('bulk_posts.post.title') }}
                    <span class="font-normal text-muted-foreground"
                        >({{ networks }})</span
                    >
                </label>
                <Input
                    :id="titleId"
                    v-model="title"
                    :disabled="locked"
                    data-testid="bulk-post-title"
                />
            </div>
            <div class="flex flex-col gap-1.5">
                <label :for="contentId" class="text-sm font-medium">{{
                    $t('bulk_posts.post.description')
                }}</label>
                <Textarea
                    :id="contentId"
                    v-model="content"
                    :disabled="locked"
                    data-testid="bulk-post-content"
                />
            </div>

            <ul
                v-if="filled(issues)"
                class="flex flex-col gap-1"
                data-testid="bulk-post-issues"
            >
                <li
                    v-for="issue in issues"
                    :key="issue.accountId"
                    class="flex items-start gap-2 rounded-md bg-warning/15 px-3 py-1.5 text-sm"
                >
                    <IconAlertTriangle
                        class="mt-0.5 size-4 shrink-0 text-warning"
                    />
                    <span>
                        <span class="font-medium">{{ issue.network }}:</span>
                        {{
                            $t(
                                `posts.form.warnings.${issue.warning.key}`,
                                mediaWarningParams(
                                    issue.warning,
                                    issue.contentType,
                                    $t,
                                ),
                            )
                        }}
                    </span>
                </li>
            </ul>
            <ul
                v-if="filled(post.errors)"
                class="flex flex-col gap-1 text-sm text-destructive-text"
                role="alert"
                data-testid="bulk-post-errors"
            >
                <li v-for="error in post.errors" :key="error">{{ error }}</li>
            </ul>
        </div>
    </li>
</template>
