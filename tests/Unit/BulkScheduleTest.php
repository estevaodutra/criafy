<?php

declare(strict_types=1);

use Carbon\CarbonImmutable;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * Runs the front end's bulk schedule (`resources/js/lib/bulkSchedule.ts`).
 *
 * @param  array<string, mixed>  $schedule
 * @param  list<string>  $filenames
 * @return array{times: list<string>, titles: list<string>}
 */
function runBulkSchedule(array $schedule = [], array $filenames = []): array
{
    $node = (new ExecutableFinder)->find('node');

    if ($node === null) {
        test()->markTestSkipped('node is unavailable');
    }

    $monday = bulkScheduleMonday();
    $input = tempnam(sys_get_temp_dir(), 'bulk-schedule');
    file_put_contents($input, json_encode([
        'schedule' => [
            'count' => 4,
            'timezone' => 'UTC',
            'now' => $monday->subDay()->toIso8601ZuluString(),
            'taken' => [],
            ...$schedule,
            'rule' => [
                'startDate' => $monday->toDateString(),
                'postsPerDay' => 3,
                'firstTime' => '09:00',
                'lastTime' => '18:00',
                'weekdays' => [0, 1, 2, 3, 4, 5, 6],
                ...data_get($schedule, 'rule', []),
            ],
        ],
        'filenames' => $filenames,
    ], JSON_THROW_ON_ERROR));

    try {
        $process = (new Process([
            $node,
            base_path('tests/fixtures/bulk-schedule-harness.ts'),
            resource_path('js'),
            $input,
        ]))->mustRun();
    } finally {
        unlink($input);
    }

    return json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
}

/** A Monday far enough ahead to be in the future whatever the day the tests run. */
function bulkScheduleMonday(): CarbonImmutable
{
    return CarbonImmutable::now('UTC')->addWeeks(2)->startOfWeek(CarbonImmutable::MONDAY);
}

/** @return list<string> */
function bulkScheduleInstants(CarbonImmutable ...$instants): array
{
    return array_map(fn (CarbonImmutable $instant): string => $instant->utc()->toIso8601String(), $instants);
}

test('posts are spread at even gaps through the day and go on to the next days', function () {
    $monday = bulkScheduleMonday();

    expect(runBulkSchedule()['times'])->toBe(bulkScheduleInstants(
        $monday->setTime(9, 0),
        $monday->setTime(13, 30),
        $monday->setTime(18, 0),
        $monday->addDay()->setTime(9, 0),
    ));
});

test('days left out of the rule get no posts', function () {
    $monday = bulkScheduleMonday();

    $times = runBulkSchedule(['count' => 3, 'rule' => ['postsPerDay' => 1, 'weekdays' => [1, 3]]])['times'];

    expect($times)->toBe(bulkScheduleInstants(
        $monday->setTime(9, 0),
        $monday->addDays(2)->setTime(9, 0),
        $monday->addWeek()->setTime(9, 0),
    ));
});

test('times that already passed or hold another post are skipped', function () {
    $monday = bulkScheduleMonday();

    $times = runBulkSchedule([
        'count' => 2,
        'now' => $monday->setTime(10, 0)->toIso8601ZuluString(),
        'taken' => bulkScheduleInstants($monday->setTime(13, 30)),
    ])['times'];

    expect($times)->toBe(bulkScheduleInstants($monday->setTime(18, 0), $monday->addDay()->setTime(9, 0)));
});

test('times are clock times of the given time zone', function () {
    $monday = bulkScheduleMonday();

    $times = runBulkSchedule(['count' => 1, 'timezone' => 'America/Sao_Paulo'])['times'];

    expect($times)->toBe(bulkScheduleInstants($monday->shiftTimezone('America/Sao_Paulo')->setTime(9, 0)));
});

test('a rule that cannot hold the posts gives no times', function (array $rule) {
    expect(runBulkSchedule(['rule' => $rule])['times'])->toBe([]);
})->with([
    'no days' => [['weekdays' => []]],
    'last time before the first' => [['lastTime' => '08:00']],
    'more posts than minutes' => [['lastTime' => '09:01']],
    'no start date' => [['startDate' => '']],
]);

test('a title starts as the name of its file', function () {
    expect(runBulkSchedule(filenames: ['my_first-video.final.mp4', 'Dica <1>.png'])['titles'])
        ->toBe(['my first video.final', 'Dica 1']);
});
