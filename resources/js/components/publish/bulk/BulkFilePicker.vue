<script setup lang="ts">
import { IconPhotoPlus, IconRefresh, IconX } from '@tabler/icons-vue';
import { computed, ref } from 'vue';

import { Button } from '@/components/ui/button';
import { Progress } from '@/components/ui/progress';
import {
    isRetryable,
    type MediaUploader,
    mediaUploadLimits,
    type UploadEntry,
} from '@/composables/useMediaUpload';
import { filled } from '@/lib/helpers';
import { acceptAttribute } from '@/lib/mediaType';

const BYTES_PER_MB = 1024 * 1024;

const props = defineProps<{
    uploader: MediaUploader;
    disabled: boolean;
}>();

const emit = defineEmits<{ files: [files: File[]] }>();

const input = ref<HTMLInputElement | null>(null);
const accept = computed(() => acceptAttribute(mediaUploadLimits().heic));
const entries = computed(() => props.uploader.entries.value);

const openPicker = (): void => input.value?.click();

const pickFiles = (event: Event): void => {
    const target = event.target as HTMLInputElement;

    emit('files', Array.from(target.files ?? []));
    target.value = '';
};

const dropFiles = (event: DragEvent): void => {
    if (props.disabled) {
        return;
    }

    emit('files', Array.from(event.dataTransfer?.files ?? []));
};

const progressOf = (entry: UploadEntry): number => {
    if (entry.state === 'uploading') {
        return entry.progress;
    }

    return 0;
};

const canRetry = (entry: UploadEntry): boolean => {
    if (entry.state === 'uploading') {
        return false;
    }

    return isRetryable(entry.reason);
};

/** Why an upload failed: the server's own message, else the reason's copy. */
const errorLabel = (
    entry: UploadEntry,
    translate: (key: string, params?: Record<string, string>) => string,
): string => {
    if (entry.state === 'uploading') {
        return '';
    }

    if (filled(entry.message)) {
        return entry.message;
    }

    return translate(`posts.composer.upload_errors.${entry.reason}`, {
        size: String(Math.round((entry.limitBytes ?? 0) / BYTES_PER_MB)),
    });
};
</script>

<template>
    <div class="flex flex-col gap-3">
        <div
            class="flex flex-col items-center gap-3 rounded-xl border border-dashed border-border-strong bg-card px-6 py-8 text-center"
            data-testid="bulk-dropzone"
            @dragover.prevent
            @drop.prevent="dropFiles"
        >
            <IconPhotoPlus
                class="size-6 text-muted-foreground"
                stroke-width="1.75"
            />
            <p class="text-sm text-muted-foreground">
                {{ $t('bulk_posts.files.drop') }}
            </p>
            <Button
                variant="outline"
                :disabled="disabled"
                data-testid="bulk-add-files"
                @click="openPicker"
            >
                {{ $t('bulk_posts.files.add') }}
            </Button>
            <input
                ref="input"
                type="file"
                multiple
                class="hidden"
                :accept="accept"
                data-testid="bulk-file-input"
                @change="pickFiles"
            />
        </div>

        <ul v-if="filled(entries)" class="flex flex-col gap-2">
            <li
                v-for="entry in entries"
                :key="entry.key"
                class="flex items-center gap-3 rounded-lg border border-border bg-card px-3 py-2 text-sm"
                data-testid="bulk-upload"
            >
                <div class="flex min-w-0 flex-1 flex-col gap-1.5">
                    <p class="truncate">{{ entry.file.name }}</p>
                    <Progress
                        v-if="entry.state === 'uploading'"
                        :model-value="progressOf(entry)"
                    />
                    <p
                        v-else
                        class="text-destructive-text"
                        role="alert"
                        data-testid="bulk-upload-error"
                    >
                        {{ errorLabel(entry, $t) }}
                    </p>
                </div>
                <Button
                    v-if="canRetry(entry)"
                    variant="ghost"
                    size="icon-sm"
                    :aria-label="$t('posts.composer.upload_retry')"
                    @click="uploader.retry(entry.key)"
                >
                    <IconRefresh class="size-4" />
                </Button>
                <Button
                    variant="ghost"
                    size="icon-sm"
                    :aria-label="$t('posts.composer.upload_remove')"
                    data-testid="bulk-upload-remove"
                    @click="uploader.remove(entry.key)"
                >
                    <IconX class="size-4" />
                </Button>
            </li>
        </ul>
    </div>
</template>
