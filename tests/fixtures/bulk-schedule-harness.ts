/**
 * Runs `bulkScheduleTimes()` and `titleFromFilename()` (`lib/bulkSchedule.ts`)
 * over the cases of a JSON file and prints the answers as JSON, for
 * `BulkScheduleTest.php`.
 *
 * Node strips type annotations on import; the resolve hook maps the `@/` alias
 * onto `resources/js/**.ts` and gives dayjs's own files their extension.
 */
import fs from 'node:fs';
import { registerHooks } from 'node:module';
import path from 'node:path';
import { pathToFileURL } from 'node:url';

const [resourcesDir, inputFile] = process.argv.slice(2);

const resolveSpecifier = (specifier: string): string => {
    if (specifier.startsWith('@/')) {
        return pathToFileURL(
            path.join(path.resolve(resourcesDir), `${specifier.slice(2)}.ts`),
        ).href;
    }

    if (specifier.startsWith('dayjs/')) {
        return `${specifier}.js`;
    }

    return specifier;
};

registerHooks({
    resolve: (specifier, context, nextResolve) =>
        nextResolve(resolveSpecifier(specifier), context),
});

const { bulkScheduleTimes, titleFromFilename } = await import(
    pathToFileURL(path.join(path.resolve(resourcesDir), 'lib/bulkSchedule.ts'))
        .href
);

const { schedule, filenames } = JSON.parse(fs.readFileSync(inputFile, 'utf8'));

console.log(
    JSON.stringify({
        times: bulkScheduleTimes(
            schedule.count,
            schedule.rule,
            schedule.timezone,
            schedule.now,
            schedule.taken,
        ),
        titles: filenames.map(titleFromFilename),
    }),
);
