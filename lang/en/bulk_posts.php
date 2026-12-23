<?php

declare(strict_types=1);

return [
    'title' => 'Bulk posts',
    'more_options' => 'More ways to create posts',
    'channels' => [
        'title' => 'Channels',
        'description' => 'Every post goes to all the channels you pick.',
        'empty' => 'Connect a channel to create posts in bulk',
    ],
    'files' => [
        'title' => 'Files',
        'description' => 'Each file becomes one post. They go out in the order you see here.',
        'drop' => 'Drop your images, videos or PDFs here',
        'add' => 'Select files',
        'limit' => 'You can add up to :max files at a time.',
    ],
    'post' => [
        'title' => 'Title',
        'description' => 'Description',
        'move_up' => 'Move up',
        'move_down' => 'Move down',
        'remove' => 'Remove',
        'saved' => 'Saved',
    ],
    'options' => [
        'title' => 'Channel options',
        'description' => 'These options apply to every post.',
    ],
    'trial_reel' => [
        'description' => 'Every video goes out as a trial reel on all the Instagram channels you picked.',
    ],
    'schedule' => [
        'title' => 'Schedule',
        'spread' => 'Spread over days',
        'spread_hint' => 'Pick how many posts go out per day, and TryPost spaces them evenly.',
        'queue' => 'Use the queue',
        'queue_hint' => 'Each post takes the channel\'s next free posting time.',
        'queue_unavailable' => 'To use the queue, set posting times for: :channels.',
        'start' => 'Start on',
        'per_day' => 'Posts per day',
        'first_time' => 'First post at',
        'last_time' => 'Last post at',
        'days' => 'Days',
        'timezone' => 'Times in :timezone',
        'invalid' => 'Pick at least one day, and a last time later than the first.',
    ],
    'blockers' => [
        'channels' => 'Pick at least one channel.',
        'files' => 'Add at least one file.',
        'uploads' => 'Wait for the uploads to finish, and remove the ones that failed.',
        'issues' => 'Some files don\'t fit a channel. Check the warnings on the posts.',
    ],
    'actions' => [
        'save_drafts' => 'Save as drafts',
        'schedule' => 'Schedule (:count)',
        'request_approval' => 'Send for approval (:count)',
    ],
    'progress' => 'Saving posts: :saved of :total',
    'result' => [
        'saved' => 'Posts saved: :count',
        'partial' => 'Posts saved: :saved of :total. Check the messages on the others and try again.',
    ],
    'errors' => [
        'save_failed' => 'Couldn\'t save this post. Check your connection and try again.',
    ],
    'discard' => [
        'title' => 'Leave without saving?',
        'description' => 'The posts you haven\'t saved yet will be lost.',
        'action' => 'Leave',
    ],
];
