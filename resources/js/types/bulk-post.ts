import type { MediaItem } from '@/types/media';

/** How the times of a bulk upload are chosen: spread over days, or each channel's next free posting time. */
export const BulkScheduleMode = {
    Spread: 'spread',
    Queue: 'queue',
} as const;

export type BulkScheduleModeValue =
    (typeof BulkScheduleMode)[keyof typeof BulkScheduleMode];

export const BulkPostState = {
    Ready: 'ready',
    Saving: 'saving',
    Saved: 'saved',
    Failed: 'failed',
} as const;

export type BulkPostStateValue =
    (typeof BulkPostState)[keyof typeof BulkPostState];

/** One file of a bulk upload and the post it becomes on every picked channel. */
export interface BulkPost {
    /** Sent with the save, so trying again never creates the post twice. */
    key: string;
    item: MediaItem;
    title: string;
    content: string;
    state: BulkPostStateValue;
    errors: string[];
    /** The instant it was saved for; null for a draft, a queued post or one not saved yet. */
    savedFor: string | null;
}

/** Posting times spread over days: wall clocks and dates of the page's time zone. */
export interface BulkScheduleRule {
    /** First day, `YYYY-MM-DD`. */
    startDate: string;
    /** Days that get posts, 0 for Sunday. */
    weekdays: number[];
    postsPerDay: number;
    /** `HH:mm` of the day's first post. */
    firstTime: string;
    /** `HH:mm` of the day's last post; unused with one post a day. */
    lastTime: string;
}

/** `meta.trial_graduation` of a reel; empty when it is not a trial. */
export const TrialReel = {
    Off: '',
    Auto: 'SS_PERFORMANCE',
    Manual: 'MANUAL',
} as const;

export type TrialReelValue = (typeof TrialReel)[keyof typeof TrialReel];
