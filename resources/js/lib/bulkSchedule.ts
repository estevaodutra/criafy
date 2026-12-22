import dayjs from '@/dayjs';
import { isEmpty } from '@/lib/helpers';
import type { BulkScheduleRule } from '@/types/bulk-post';

/** A time closer than this could pass while the posts before it are still being saved. */
const LEAD_MINUTES = 5;

const DAY_FORMAT = 'YYYY-MM-DD';

const minutesOf = (time: string): number => {
    const [hours, minutes] = time.split(':').map(Number);

    return hours * 60 + minutes;
};

const clockOf = (minutes: number): string => {
    const hour = String(Math.floor(minutes / 60)).padStart(2, '0');
    const minute = String(minutes % 60).padStart(2, '0');

    return `${hour}:${minute}`;
};

/** Whether the rule yields times at all: a start, a day, and room for each of the day's posts. */
export const isValidBulkSchedule = (rule: BulkScheduleRule): boolean => {
    if (isEmpty(rule.startDate) || isEmpty(rule.weekdays)) {
        return false;
    }

    if (isEmpty(rule.firstTime)) {
        return false;
    }

    if (rule.postsPerDay === 1) {
        return true;
    }

    if (isEmpty(rule.lastTime)) {
        return false;
    }

    return (
        minutesOf(rule.lastTime) - minutesOf(rule.firstTime) >=
        rule.postsPerDay - 1
    );
};

/** The day's posting times, at even gaps from the first to the last. */
export const dailyTimes = (rule: BulkScheduleRule): string[] => {
    if (rule.postsPerDay === 1) {
        return [rule.firstTime];
    }

    const first = minutesOf(rule.firstTime);
    const gap = (minutesOf(rule.lastTime) - first) / (rule.postsPerDay - 1);

    return Array.from({ length: rule.postsPerDay }, (_, index) =>
        clockOf(Math.round(first + gap * index)),
    );
};

/**
 * The next `count` instants (UTC, ISO 8601) of the rule in a time zone, in
 * order. Times already behind `now` and those in `taken` are left out.
 */
export const bulkScheduleTimes = (
    count: number,
    rule: BulkScheduleRule,
    timezone: string,
    now: string,
    taken: string[] = [],
): string[] => {
    if (!isValidBulkSchedule(rule)) {
        return [];
    }

    const earliest = dayjs.utc(now).add(LEAD_MINUTES, 'minute');
    const today = earliest.tz(timezone).format(DAY_FORMAT);
    const clocks = dailyTimes(rule);
    const times: string[] = [];
    let day = dayjs.utc(rule.startDate < today ? today : rule.startDate);

    while (times.length < count) {
        if (rule.weekdays.includes(day.day())) {
            const dayTimes = clocks
                .map((clock) =>
                    dayjs
                        .tz(`${day.format(DAY_FORMAT)}T${clock}`, timezone)
                        .utc(),
                )
                .filter((instant) => !instant.isBefore(earliest))
                .map((instant) => instant.format())
                .filter((instant) => !taken.includes(instant));

            times.push(...dayTimes);
        }

        day = day.add(1, 'day');
    }

    return times.slice(0, count);
};

/** A post title from its file's name: "my_first-video.mp4" becomes "my first video". */
export const titleFromFilename = (filename: string): string =>
    filename
        .replace(/\.[^.]+$/, '')
        .replace(/[<>]/g, '')
        .replace(/[_\-\s]+/g, ' ')
        .trim();
