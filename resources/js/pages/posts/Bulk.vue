<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { IconPlugConnected, IconStack2 } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, onMounted, ref } from 'vue';
import { toast } from 'vue-sonner';

import ChannelAvatar from '@/components/ChannelAvatar.vue';
import EmptyState from '@/components/EmptyState.vue';
import ComposerDiscardDialog from '@/components/posts/composer/ComposerDiscardDialog.vue';
import ComposerNetworkSettings from '@/components/posts/composer/ComposerNetworkSettings.vue';
import ContentTypeRadioGroup from '@/components/posts/editor/ContentTypeRadioGroup.vue';
import BulkFilePicker from '@/components/publish/bulk/BulkFilePicker.vue';
import BulkPostRow from '@/components/publish/bulk/BulkPostRow.vue';
import BulkSchedule from '@/components/publish/bulk/BulkSchedule.vue';
import BulkTrialReel from '@/components/publish/bulk/BulkTrialReel.vue';
import { Button } from '@/components/ui/button';
import { useUnsavedChanges } from '@/composables/composer/useUnsavedChanges';
import {
    bulkContentTypeOptions,
    MAX_BULK_POSTS,
    useBulkPosts,
} from '@/composables/publish/useBulkPosts';
import { useComposerData } from '@/composables/useComposerData';
import { useConnectChannelDialog } from '@/composables/useConnectChannelDialog';
import {
    mediaUploadLimits,
    useMediaUpload,
} from '@/composables/useMediaUpload';
import { getPlatformLabel } from '@/composables/usePlatformLogo';
import { useWorkspaceAbilities } from '@/composables/useWorkspaceAbilities';
import AppLayout from '@/layouts/AppLayout.vue';
import { blank, filled } from '@/lib/helpers';
import { index as postsIndex } from '@/routes/app/posts';
import { isContentType } from '@/types/content-type';
import type { MediaItem } from '@/types/media';
import { PostStatus } from '@/types/post';
import type {
    ComposerAccount,
    DestinationDraft,
} from '@/types/post-composition';

const props = defineProps<{ channelIds: string[] }>();

const { canManageAccounts, requiresApproval } = useWorkspaceAbilities();
const { open: openConnectChannel, openAt: openConnectChannelAt } =
    useConnectChannelDialog();
const {
    socialAccounts,
    platformConfigs,
    pinterestBoards,
    tiktokCreatorInfos,
    load,
} = useComposerData();

onMounted(() => void load());

const bulk = useBulkPosts(socialAccounts, props.channelIds);
const {
    posts,
    selectedIds,
    selectedAccounts,
    timezone,
    optionErrors,
    saving,
    mode,
    rule,
    accountsWithoutQueue,
    pendingPosts,
    savedCount,
    plannedTimes,
    hasValidSchedule,
    titleNetworks,
    postsWithIssues,
    instagramAccounts,
    trialReel,
} = bulk;

/** File names as picked: the server keeps them in lower case. */
const pickedNames = new Map<string, string>();

const nameOf = (item: MediaItem): string => {
    const stored = item.original_filename ?? '';

    return pickedNames.get(stored.toLowerCase()) ?? stored;
};

const uploader = useMediaUpload({
    limits: mediaUploadLimits,
    onReady: (item) => bulk.addMedia(item, nameOf(item)),
});
const uploadsPending = computed(() => filled(uploader.entries.value));

/** Adds files in the order of their names, so "2" comes before "10". */
const addFiles = (files: File[]): void => {
    const room =
        MAX_BULK_POSTS - posts.value.length - uploader.entries.value.length;

    if (files.length > room) {
        toast.error(
            trans('bulk_posts.files.limit', { max: String(MAX_BULK_POSTS) }),
        );
    }

    const sorted = [...files]
        .sort((a, b) =>
            a.name.localeCompare(b.name, undefined, { numeric: true }),
        )
        .slice(0, Math.max(0, room));

    sorted.forEach((file) =>
        pickedNames.set(file.name.toLowerCase(), file.name),
    );
    uploader.add(sorted);
};

const isSelected = (id: string): boolean => selectedIds.value.includes(id);

/** The shared options of a channel, shown against the first file. */
const settingsDestination = (
    account: ComposerAccount,
): DestinationDraft & { content: string; media: MediaItem[] } => {
    const media = posts.value.slice(0, 1).map((post) => post.item);
    const meta = bulk.metas[account.id] ?? {};

    if (blank(media)) {
        return {
            social_account_id: account.id,
            content_type: bulk.pickedContentType(account),
            meta,
            content: '',
            media,
        };
    }

    return {
        social_account_id: account.id,
        content_type: bulk.contentTypeFor(account, media[0]),
        meta,
        content: '',
        media,
    };
};

const pickContentType = (id: string, value: string): void => {
    if (isContentType(value)) {
        bulk.setContentType(id, value);
    }
};

const linkFacebook = (id: string): void =>
    openConnectChannelAt('instagram-facebook', id);

/** What still keeps the posts from being saved, as a lang key; null when nothing does. */
const draftBlocker = computed((): string | null => {
    if (blank(selectedAccounts.value)) {
        return 'bulk_posts.blockers.channels';
    }

    if (uploadsPending.value) {
        return 'bulk_posts.blockers.uploads';
    }

    if (blank(pendingPosts.value)) {
        return 'bulk_posts.blockers.files';
    }

    return null;
});
const scheduleBlocker = computed((): string | null => {
    if (filled(draftBlocker.value)) {
        return draftBlocker.value;
    }

    if (filled(postsWithIssues.value)) {
        return 'bulk_posts.blockers.issues';
    }

    if (!hasValidSchedule.value) {
        return 'bulk_posts.schedule.invalid';
    }

    return null;
});
const cannotSaveDrafts = computed((): boolean => {
    if (saving.value) {
        return true;
    }

    return filled(draftBlocker.value);
});
const cannotSchedule = computed((): boolean => {
    if (saving.value) {
        return true;
    }

    return filled(scheduleBlocker.value);
});

const scheduleKey = computed((): string => {
    if (requiresApproval.value) {
        return 'bulk_posts.actions.request_approval';
    }

    return 'bulk_posts.actions.schedule';
});
const pendingCount = computed(() => String(pendingPosts.value.length));
const progress = computed(() => ({
    saved: String(savedCount.value),
    total: String(posts.value.length),
}));

const finished = ref(false);
const hasUnsavedWork = (): boolean => {
    if (finished.value) {
        return false;
    }

    return filled(pendingPosts.value) || uploadsPending.value || saving.value;
};
const goToSchedule = (): void => router.visit(postsIndex.url());
const { confirming, guard, discard, keepEditing, leave } = useUnsavedChanges(
    hasUnsavedWork,
    goToSchedule,
);
const cancel = (): void => guard(goToSchedule);

const tabFor = (
    status: typeof PostStatus.Draft | typeof PostStatus.Scheduled,
): string => {
    if (status === PostStatus.Draft) {
        return 'drafts';
    }

    if (requiresApproval.value) {
        return 'approvals';
    }

    return 'queue';
};

const save = async (
    status: typeof PostStatus.Draft | typeof PostStatus.Scheduled,
): Promise<void> => {
    const total = posts.value.length;
    const savedAll = await bulk.saveAll(status);

    if (!savedAll) {
        toast.error(trans('bulk_posts.result.partial', progress.value));

        return;
    }

    leave(() => {
        finished.value = true;
        router.visit(postsIndex.url({ query: { tab: tabFor(status) } }), {
            onSuccess: () =>
                void toast.success(
                    trans('bulk_posts.result.saved', { count: String(total) }),
                ),
        });
    });
};
const saveDrafts = (): void => void save(PostStatus.Draft);
const schedule = (): void => void save(PostStatus.Scheduled);
</script>

<template>
    <Head :title="$t('bulk_posts.title')" />

    <AppLayout :title="$t('bulk_posts.title')" :icon="IconStack2">
        <EmptyState
            v-if="blank(socialAccounts)"
            :icon="IconPlugConnected"
            :title="$t('bulk_posts.channels.empty')"
        >
            <template v-if="canManageAccounts" #action>
                <Button @click="openConnectChannel">{{
                    $t('channels.connect')
                }}</Button>
            </template>
        </EmptyState>

        <div
            v-else
            class="mx-auto flex w-full max-w-4xl flex-col gap-10 px-4 pt-4 pb-8"
            data-testid="bulk-posts-page"
        >
            <section class="flex flex-col gap-4">
                <div>
                    <h2 class="font-heading text-base font-medium">
                        {{ $t('bulk_posts.channels.title') }}
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        {{ $t('bulk_posts.channels.description') }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="account in socialAccounts"
                        :key="account.id"
                        type="button"
                        :aria-pressed="isSelected(account.id)"
                        :disabled="saving"
                        :data-testid="`bulk-channel-${account.id}`"
                        class="flex max-w-full cursor-pointer items-center gap-2 rounded-xl border border-border-strong bg-card py-2 ps-2 pe-3 text-start opacity-70 outline-none focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring disabled:cursor-not-allowed aria-pressed:border-foreground aria-pressed:bg-secondary aria-pressed:opacity-100"
                        @click="bulk.toggleAccount(account.id)"
                    >
                        <ChannelAvatar
                            :status="account.status"
                            :account-id="account.id"
                            :platform="account.platform"
                            :src="account.avatar_url"
                            :name="account.display_label"
                            :size="32"
                        />
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-medium">{{
                                account.display_label
                            }}</span>
                            <span
                                class="block truncate text-xs text-muted-foreground"
                                >{{ getPlatformLabel(account.platform) }}</span
                            >
                        </span>
                    </button>
                </div>
            </section>

            <section
                v-if="filled(instagramAccounts)"
                class="flex flex-col gap-4"
                data-testid="bulk-trial-reel-section"
            >
                <div>
                    <h2 class="font-heading text-base font-medium">
                        {{ $t('posts.form.instagram.trial_reel.label') }}
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        {{ $t('bulk_posts.trial_reel.description') }}
                    </p>
                </div>
                <BulkTrialReel
                    :value="trialReel"
                    :disabled="saving"
                    @update:value="bulk.setTrialReel"
                />
            </section>

            <section class="flex flex-col gap-4">
                <div>
                    <h2 class="font-heading text-base font-medium">
                        {{ $t('bulk_posts.schedule.title') }}
                    </h2>
                </div>
                <BulkSchedule
                    v-model:mode="mode"
                    v-model:rule="rule"
                    :timezone="timezone"
                    :accounts-without-queue="accountsWithoutQueue"
                    :valid="hasValidSchedule"
                    :disabled="saving"
                />
            </section>

            <section
                v-if="filled(selectedAccounts)"
                class="hidden flex-col gap-4 has-[[data-channel-settings]>*>*]:flex has-[[role=alert]]:flex has-[[role=radiogroup]]:flex"
                data-testid="bulk-options"
            >
                <div>
                    <h2 class="font-heading text-base font-medium">
                        {{ $t('bulk_posts.options.title') }}
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        {{ $t('bulk_posts.options.description') }}
                    </p>
                </div>
                <ul
                    v-if="filled(optionErrors)"
                    class="flex flex-col gap-1 text-sm text-destructive-text"
                    role="alert"
                    data-testid="bulk-option-errors"
                >
                    <li v-for="error in optionErrors" :key="error">
                        {{ error }}
                    </li>
                </ul>
                <div
                    v-for="(account, index) in selectedAccounts"
                    :key="account.id"
                    class="hidden flex-col gap-3 rounded-xl border border-border bg-card p-4 has-[[data-channel-settings]>*>*]:flex has-[[role=radiogroup]]:flex"
                    :data-testid="`bulk-options-${account.id}`"
                >
                    <div class="flex items-center gap-2">
                        <ChannelAvatar
                            :platform="account.platform"
                            :src="account.avatar_url"
                            :name="account.display_label"
                            :size="24"
                        />
                        <p class="truncate text-sm font-medium">
                            {{ account.display_label }}
                        </p>
                    </div>
                    <ContentTypeRadioGroup
                        v-if="filled(bulkContentTypeOptions(account.platform))"
                        :options="bulkContentTypeOptions(account.platform)"
                        :model-value="bulk.pickedContentType(account)"
                        :test-id-prefix="`bulk-type-${account.id}`"
                        :disabled="saving"
                        @update:model-value="
                            pickContentType(account.id, $event)
                        "
                    />
                    <div class="contents" data-channel-settings>
                        <ComposerNetworkSettings
                            :account="account"
                            :destination="settingsDestination(account)"
                            :platform-index="index"
                            :platform-config="platformConfigs[account.id]"
                            :pinterest-boards="pinterestBoards[account.id]"
                            :tiktok-creator-info="
                                tiktokCreatorInfos[account.id]
                            "
                            :disabled="saving"
                            title-per-post
                            @update:meta="bulk.setMeta(account.id, $event)"
                            @link-facebook="linkFacebook(account.id)"
                        />
                    </div>
                </div>
            </section>

            <section class="flex flex-col gap-4">
                <div>
                    <h2 class="font-heading text-base font-medium">
                        {{ $t('bulk_posts.files.title') }}
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        {{ $t('bulk_posts.files.description') }}
                    </p>
                </div>
                <BulkFilePicker
                    :uploader="uploader"
                    :disabled="saving"
                    @files="addFiles"
                />
                <ol
                    v-if="filled(posts)"
                    class="flex flex-col gap-3"
                    data-testid="bulk-posts"
                >
                    <BulkPostRow
                        v-for="(post, index) in posts"
                        :key="post.key"
                        v-model:title="post.title"
                        v-model:content="post.content"
                        :post="post"
                        :position="index + 1"
                        :first="index === 0"
                        :last="index === posts.length - 1"
                        :time="plannedTimes.get(post.key) ?? null"
                        :timezone="timezone"
                        :title-networks="titleNetworks"
                        :issues="bulk.mediaIssues(post)"
                        :disabled="saving"
                        @move="bulk.movePost(post.key, $event)"
                        @remove="bulk.removePost(post.key)"
                    />
                </ol>
            </section>

            <footer
                class="sticky bottom-0 z-10 flex flex-wrap items-center justify-end gap-2 border-t border-border bg-background py-4"
            >
                <p
                    v-if="saving"
                    class="me-auto text-sm text-muted-foreground"
                    role="status"
                    data-testid="bulk-progress"
                >
                    {{ $t('bulk_posts.progress', progress) }}
                </p>
                <p
                    v-else-if="scheduleBlocker"
                    class="me-auto text-sm text-muted-foreground"
                    data-testid="bulk-blocker"
                >
                    {{ $t(scheduleBlocker) }}
                </p>
                <Button
                    variant="outline"
                    :disabled="saving"
                    data-testid="bulk-cancel"
                    @click="cancel"
                >
                    {{ $t('common.cancel') }}
                </Button>
                <Button
                    variant="outline"
                    :disabled="cannotSaveDrafts"
                    data-testid="bulk-save-drafts"
                    @click="saveDrafts"
                >
                    {{ $t('bulk_posts.actions.save_drafts') }}
                </Button>
                <Button
                    :disabled="cannotSchedule"
                    data-testid="bulk-schedule"
                    @click="schedule"
                >
                    {{ $t(scheduleKey, { count: pendingCount }) }}
                </Button>
            </footer>
        </div>

        <ComposerDiscardDialog
            :open="confirming"
            :title="$t('bulk_posts.discard.title')"
            :description="$t('bulk_posts.discard.description')"
            :action="$t('bulk_posts.discard.action')"
            test-id="bulk-discard-dialog"
            cancel-test-id="bulk-discard-cancel"
            action-test-id="bulk-discard-confirm"
            @cancel="keepEditing"
            @confirm="discard"
        />
    </AppLayout>
</template>
