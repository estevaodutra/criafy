import { useHttp } from '@inertiajs/vue3';
import { trans } from 'laravel-vue-i18n';
import { computed, type ComputedRef, reactive, ref, watch } from 'vue';

import { useComposerTimezone } from '@/composables/composer/useComposerTimezone';
import {
    getMediaValidationWarning,
    type MediaValidationWarning,
} from '@/composables/useMedia';
import {
    type ContentTypeOption,
    getContentTypeOptions,
    getPickableContentTypeOptions,
    getPlatformLabel,
} from '@/composables/usePlatformLogo';
import date from '@/date';
import dayjs from '@/dayjs';
import {
    bulkScheduleTimes,
    isValidBulkSchedule,
    titleFromFilename,
} from '@/lib/bulkSchedule';
import { derivedContentTypeFor } from '@/lib/derivedContentType';
import { blank, filled } from '@/lib/helpers';
import { extractErrorMessage } from '@/lib/httpError';
import { uuid } from '@/lib/uuid';
import { store as storeBulkPost } from '@/routes/app/posts/bulk';
import {
    type BulkPost,
    BulkPostState,
    BulkScheduleMode,
    type BulkScheduleModeValue,
    type BulkScheduleRule,
    TrialReel,
    type TrialReelValue,
} from '@/types/bulk-post';
import {
    ContentType,
    type ContentTypeValue,
    MEDIALESS_CONTENT_TYPES,
} from '@/types/content-type';
import type { MediaItem } from '@/types/media';
import { Platform, type PlatformValue } from '@/types/platform';
import { PostStatus } from '@/types/post';
import type {
    ComposerAccount,
    DestinationDraft,
} from '@/types/post-composition';

export const MAX_BULK_POSTS = 100;

/** Networks whose posts carry a title of their own next to the text. */
const TITLED_PLATFORMS: readonly PlatformValue[] = [
    Platform.YouTube,
    Platform.Pinterest,
];

const INSTAGRAM_PLATFORMS: readonly PlatformValue[] = [
    Platform.Instagram,
    Platform.InstagramFacebook,
];

/** A channel option every post shares, unlike the title, which each post has. */
const SHARED_OPTION_ERROR = /^destinations\.\d+\.meta\.(?!title$)/;

type BulkSaveStatus = typeof PostStatus.Draft | typeof PostStatus.Scheduled;

export interface BulkMediaIssue {
    accountId: string;
    /** The network that refuses the file, named in the warning. */
    network: string;
    contentType: ContentTypeValue;
    warning: MediaValidationWarning;
}

/** The post types a channel offers here: every post holds a file, so none that takes no media. */
export const bulkContentTypeOptions = (platform: string): ContentTypeOption[] =>
    getPickableContentTypeOptions(platform).filter(
        (option) => !MEDIALESS_CONTENT_TYPES.has(option.value),
    );

/**
 * The state of the bulk page: one post per file, the channels they all go to
 * with one set of options per channel, and when each goes out. Posts are saved
 * one by one, so one the network's rules refuse never holds the others back.
 */
export const useBulkPosts = (
    accounts: ComputedRef<ComposerAccount[]>,
    initialAccountIds: string[],
) => {
    const http = useHttp<Record<string, never>, { post_ids: string[] }>({});

    const posts = ref<BulkPost[]>([]);
    const selectedIds = ref<string[]>([...initialAccountIds]);
    const contentTypes = reactive<Record<string, ContentTypeValue>>({});
    const metas = reactive<Record<string, Record<string, unknown>>>({});
    const optionErrors = ref<string[]>([]);
    const saving = ref(false);
    const now = ref(dayjs.utc().format());

    const selectedAccounts = computed(() =>
        accounts.value.filter((account) =>
            selectedIds.value.includes(account.id),
        ),
    );
    const timezone = useComposerTimezone(() => selectedAccounts.value);

    const mode = ref<BulkScheduleModeValue>(BulkScheduleMode.Spread);
    const rule = ref<BulkScheduleRule>({
        startDate: date.userNow().add(1, 'day').format('YYYY-MM-DD'),
        weekdays: [0, 1, 2, 3, 4, 5, 6],
        postsPerDay: 1,
        firstTime: '09:00',
        lastTime: '18:00',
    });

    const accountsWithoutQueue = computed(() =>
        selectedAccounts.value.filter(
            (account) => account.has_posting_schedule !== true,
        ),
    );

    watch(accountsWithoutQueue, (missing) => {
        if (filled(missing)) {
            mode.value = BulkScheduleMode.Spread;
        }
    });

    const pendingPosts = computed(() =>
        posts.value.filter((post) => post.state !== BulkPostState.Saved),
    );
    const savedCount = computed(
        () => posts.value.length - pendingPosts.value.length,
    );

    /** The instant of each post still to be saved, by its key. */
    const plannedTimes = computed((): Map<string, string> => {
        if (mode.value === BulkScheduleMode.Queue) {
            return new Map();
        }

        const times = bulkScheduleTimes(
            pendingPosts.value.length,
            rule.value,
            timezone.value,
            now.value,
            posts.value.map((post) => post.savedFor).filter(filled),
        );

        return new Map(
            times.map((time, index) => [pendingPosts.value[index].key, time]),
        );
    });

    const hasValidSchedule = computed((): boolean => {
        if (mode.value === BulkScheduleMode.Queue) {
            return true;
        }

        return isValidBulkSchedule(rule.value);
    });

    const titleNetworks = computed((): string[] => {
        const platforms = selectedAccounts.value
            .map((account) => account.platform)
            .filter((platform) => TITLED_PLATFORMS.includes(platform));

        return [...new Set(platforms)].map(getPlatformLabel);
    });

    const contentTypeFor = (
        account: ComposerAccount,
        item: MediaItem,
    ): ContentTypeValue => {
        const derived = derivedContentTypeFor(account.platform, [item]);

        if (filled(derived)) {
            return derived;
        }

        return pickedContentType(account);
    };

    /** The type picked for a channel, else its network's first one. */
    const pickedContentType = (account: ComposerAccount): ContentTypeValue => {
        const picked = contentTypes[account.id];

        if (filled(picked)) {
            return picked;
        }

        return getContentTypeOptions(account.platform)[0].value;
    };

    /** Every picked channel whose rules this post's file does not meet. */
    const mediaIssues = (post: BulkPost): BulkMediaIssue[] =>
        selectedAccounts.value.flatMap((account) => {
            const contentType = contentTypeFor(account, post.item);
            const warning = getMediaValidationWarning(contentType, [post.item]);

            if (!filled(warning)) {
                return [];
            }

            return [
                {
                    accountId: account.id,
                    network: getPlatformLabel(account.platform),
                    contentType,
                    warning,
                },
            ];
        });

    const postsWithIssues = computed(() =>
        pendingPosts.value.filter((post) => filled(mediaIssues(post))),
    );

    const instagramAccounts = computed(() =>
        selectedAccounts.value.filter((account) =>
            INSTAGRAM_PLATFORMS.includes(account.platform),
        ),
    );

    const trialReelOf = (id: string): TrialReelValue => {
        const stored = metas[id]?.trial_graduation;
        const known = Object.values(TrialReel).find(
            (value) => value === stored,
        );

        return known ?? TrialReel.Off;
    };

    /** The trial reel choice the picked Instagram channels share; null when they differ. */
    const trialReel = computed((): TrialReelValue | null => {
        const values = new Set(
            instagramAccounts.value.map((account) => trialReelOf(account.id)),
        );

        if (values.size !== 1) {
            return null;
        }

        return [...values][0];
    });

    /** The type each channel had before the trial made it a Reel, to go back to. */
    const typesBeforeTrial = new Map<string, ContentTypeValue | undefined>();

    const setTrialReelOf = (id: string, value: TrialReelValue): void => {
        if (blank(value)) {
            setMeta(id, { ...metas[id], trial_graduation: null });
            restoreTypeBeforeTrial(id);

            return;
        }

        if (contentTypes[id] !== ContentType.InstagramReel) {
            typesBeforeTrial.set(id, contentTypes[id]);
            contentTypes[id] = ContentType.InstagramReel;
        }

        // Instagram takes no collaborators on a trial reel.
        setMeta(id, {
            ...metas[id],
            trial_graduation: value,
            collaborators: [],
        });
    };

    const restoreTypeBeforeTrial = (id: string): void => {
        if (!typesBeforeTrial.has(id)) {
            return;
        }

        const previous = typesBeforeTrial.get(id);
        typesBeforeTrial.delete(id);

        if (filled(previous)) {
            contentTypes[id] = previous;

            return;
        }

        delete contentTypes[id];
    };

    /** Makes every picked Instagram channel publish trial reels, or none. */
    const setTrialReel = (value: TrialReelValue): void =>
        instagramAccounts.value.forEach((account) =>
            setTrialReelOf(account.id, value),
        );

    const toggleAccount = (id: string): void => {
        optionErrors.value = [];

        if (selectedIds.value.includes(id)) {
            selectedIds.value = selectedIds.value.filter(
                (selected) => selected !== id,
            );

            return;
        }

        const sharedTrial = trialReel.value;
        selectedIds.value = [...selectedIds.value, id];

        const isInstagram = instagramAccounts.value.some(
            (account) => account.id === id,
        );

        if (isInstagram && filled(sharedTrial)) {
            setTrialReelOf(id, sharedTrial);
        }
    };

    const setContentType = (id: string, value: ContentTypeValue): void => {
        typesBeforeTrial.delete(id);
        contentTypes[id] = value;

        if (value !== ContentType.InstagramReel && filled(trialReelOf(id))) {
            setMeta(id, { ...metas[id], trial_graduation: null });
        }
    };

    const setMeta = (id: string, value: Record<string, unknown>): void => {
        metas[id] = value;
        optionErrors.value = [];
    };

    const addMedia = (item: MediaItem, filename: string): void => {
        posts.value.push({
            key: uuid(),
            item,
            title: titleFromFilename(filename),
            content: '',
            state: BulkPostState.Ready,
            errors: [],
            savedFor: null,
        });
    };

    const removePost = (key: string): void => {
        posts.value = posts.value.filter((post) => post.key !== key);
    };

    /** Swaps a post with the one `offset` places away, which moves its time too. */
    const movePost = (key: string, offset: 1 | -1): void => {
        const from = posts.value.findIndex((post) => post.key === key);
        const to = from + offset;

        if (to < 0 || to >= posts.value.length) {
            return;
        }

        const next = [...posts.value];
        [next[from], next[to]] = [next[to], next[from]];
        posts.value = next;
    };

    const metaFor = (
        account: ComposerAccount,
        post: BulkPost,
    ): Record<string, unknown> => {
        const meta = metas[account.id] ?? {};

        if (!TITLED_PLATFORMS.includes(account.platform) || blank(post.title)) {
            return meta;
        }

        return { ...meta, title: post.title.trim() };
    };

    const destinationsFor = (post: BulkPost): DestinationDraft[] =>
        selectedAccounts.value.map((account) => ({
            social_account_id: account.id,
            content_type: contentTypeFor(account, post.item),
            meta: metaFor(account, post),
        }));

    const timingFor = (
        status: BulkSaveStatus,
        time: string | null,
    ): { scheduled_at: string | null; queue: 'next' | null } => {
        if (status === PostStatus.Draft) {
            return { scheduled_at: null, queue: null };
        }

        if (mode.value === BulkScheduleMode.Queue) {
            return { scheduled_at: null, queue: 'next' };
        }

        return { scheduled_at: time, queue: null };
    };

    /** The messages of a refused save, or null once the post is saved. */
    const requestSave = async (
        payload: Record<string, unknown>,
    ): Promise<Record<string, string> | null> => {
        try {
            const result = await http
                .transform(() => payload as Record<string, never>)
                .post(storeBulkPost.url());

            if (filled(result)) {
                return null;
            }

            return { ...http.errors } as Record<string, string>;
        } catch (error) {
            return {
                request:
                    extractErrorMessage(error) ??
                    trans('bulk_posts.errors.save_failed'),
            };
        }
    };

    /** Saves one post; false when a shared option is wrong, which every other post would hit too. */
    const savePost = async (
        post: BulkPost,
        status: BulkSaveStatus,
        time: string | null,
    ): Promise<boolean> => {
        const timing = timingFor(status, time);

        post.state = BulkPostState.Saving;
        post.errors = [];

        const errors = await requestSave({
            key: post.key,
            status,
            content: post.content,
            media: [post.item],
            destinations: destinationsFor(post),
            ...timing,
        });

        if (errors === null) {
            post.state = BulkPostState.Saved;
            post.savedFor = timing.scheduled_at;

            return true;
        }

        const shared = Object.entries(errors)
            .filter(([field]) => SHARED_OPTION_ERROR.test(field))
            .map(([, message]) => message);

        if (filled(shared)) {
            post.state = BulkPostState.Ready;
            optionErrors.value = [...new Set(shared)];

            return false;
        }

        post.state = BulkPostState.Failed;
        post.errors = [...new Set(Object.values(errors))];

        return true;
    };

    /** Saves every pending post in order and returns whether all of them were saved. */
    const saveAll = async (status: BulkSaveStatus): Promise<boolean> => {
        if (saving.value) {
            return false;
        }

        saving.value = true;
        optionErrors.value = [];
        now.value = dayjs.utc().format();

        const times = new Map(plannedTimes.value);

        for (const post of pendingPosts.value.slice()) {
            const goesOn = await savePost(
                post,
                status,
                times.get(post.key) ?? null,
            );

            if (!goesOn) {
                break;
            }
        }

        saving.value = false;

        return blank(pendingPosts.value);
    };

    return {
        posts,
        selectedIds,
        selectedAccounts,
        timezone,
        metas,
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
        pickedContentType,
        contentTypeFor,
        mediaIssues,
        instagramAccounts,
        trialReel,
        setTrialReel,
        toggleAccount,
        setContentType,
        setMeta,
        addMedia,
        removePost,
        movePost,
        saveAll,
    };
};
