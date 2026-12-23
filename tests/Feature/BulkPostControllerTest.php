<?php

declare(strict_types=1);

use App\Dto\MediaItem;
use App\Enums\Instagram\TrialGraduation;
use App\Enums\Media\Type as MediaType;
use App\Enums\Post\ScheduleMode;
use App\Enums\Post\Status;
use App\Enums\PostPlatform\ContentType;
use App\Enums\SocialAccount\Platform;
use App\Models\Media;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Support\PostingSchedule;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

beforeEach(function () {
    Queue::fake();
    Storage::fake();
    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('admin'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    $this->linkedin = SocialAccount::factory()->linkedin()->create(['workspace_id' => $this->workspace->id]);
    $this->x = SocialAccount::factory()->x()->create(['workspace_id' => $this->workspace->id]);
});

/**
 * One post of the batch, as the bulk page sends it.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function bulkPostPayload(array $overrides = []): array
{
    $test = test();
    $media = Media::factory()->stored()->temporaryUpload($test->workspace)->create();

    return [
        'key' => (string) Str::uuid(),
        'status' => Status::Scheduled->value,
        'content' => '<p>First tip</p>',
        'media' => [MediaItem::fromMedia($media)->toArray()],
        'scheduled_at' => now()->addDay()->startOfHour()->toIso8601String(),
        'queue' => null,
        'destinations' => [
            ['social_account_id' => $test->linkedin->id, 'content_type' => ContentType::LinkedInPost->value, 'meta' => []],
            ['social_account_id' => $test->x->id, 'content_type' => ContentType::XPost->value, 'meta' => []],
        ],
        ...$overrides,
    ];
}

test('the bulk page opens with the asked channels of the workspace only', function () {
    $foreign = SocialAccount::factory()->x()->create();

    $this->actingAs($this->user)
        ->get(route('app.posts.bulk.create', ['channels' => [$this->x->id, $foreign->id, 'not-an-id']]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('posts/Bulk', false)
            ->where('channelIds', [$this->x->id]));
});

test('a post of the batch is scheduled on every picked channel', function () {
    $payload = bulkPostPayload();

    $this->actingAs($this->user)
        ->postJson(route('app.posts.bulk.store'), $payload)
        ->assertCreated()
        ->assertJsonCount(2, 'post_ids');

    $posts = Post::query()->get();

    expect($posts->pluck('social_account_id')->all())->toEqualCanonicalizing([$this->linkedin->id, $this->x->id]);
    $posts->each(fn (Post $post) => expect($post->status)->toBe(Status::Scheduled)
        ->and($post->scheduled_at->equalTo($payload['scheduled_at']))->toBeTrue()
        ->and($post->media)->toHaveCount(1));
});

test('a post of the batch can be saved as a draft', function () {
    $this->actingAs($this->user)
        ->postJson(route('app.posts.bulk.store'), bulkPostPayload(['status' => Status::Draft->value, 'scheduled_at' => null]))
        ->assertCreated();

    expect(Post::query()->where('status', Status::Draft)->count())->toBe(2);
});

test('queued posts of the batch take one free slot after another', function () {
    $schedule = PostingSchedule::empty();
    foreach (range(0, 6) as $day) {
        $schedule = $schedule->withTime($day, '09:00');
    }
    $this->x->update(['posting_schedule' => $schedule]);
    $destinations = [['social_account_id' => $this->x->id, 'content_type' => ContentType::XPost->value, 'meta' => []]];

    foreach (range(1, 2) as $ignored) {
        $this->actingAs($this->user)
            ->postJson(route('app.posts.bulk.store'), bulkPostPayload(['queue' => 'next', 'scheduled_at' => null, 'destinations' => $destinations]))
            ->assertCreated();
    }

    $posts = Post::query()->orderBy('scheduled_at')->get();

    expect($posts)->toHaveCount(2)
        ->and($posts->every(fn (Post $post): bool => $post->schedule_mode === ScheduleMode::Queue))->toBeTrue()
        ->and($posts->last()->scheduled_at->equalTo($posts->first()->scheduled_at->addDay()))->toBeTrue();
});

test('a member who needs approval sends the batch for approval', function () {
    $member = workspaceMember($this->workspace, 'approval');

    $this->actingAs($member)
        ->postJson(route('app.posts.bulk.store'), bulkPostPayload())
        ->assertCreated();

    expect(Post::query()->where('status', Status::PendingApproval)->count())->toBe(2);
});

test('sending the same post again does not create it twice', function () {
    $payload = bulkPostPayload();

    $first = $this->actingAs($this->user)->postJson(route('app.posts.bulk.store'), $payload)->assertCreated();
    $second = $this->postJson(route('app.posts.bulk.store'), $payload)->assertCreated();

    expect($second->json('post_ids'))->toBe($first->json('post_ids'))
        ->and(Post::query()->count())->toBe(2);
});

test('a refused post creates nothing and can be sent again with the same key', function () {
    $payload = bulkPostPayload();

    $this->actingAs($this->user)
        ->postJson(route('app.posts.bulk.store'), [...$payload, 'content' => '<p>'.str_repeat('a', 5000).'</p>'])
        ->assertUnprocessable();

    expect(Post::query()->count())->toBe(0);

    $this->postJson(route('app.posts.bulk.store'), $payload)->assertCreated();
});

test('a channel of another workspace is refused', function () {
    $foreign = SocialAccount::factory()->x()->create();

    $this->actingAs($this->user)
        ->postJson(route('app.posts.bulk.store'), bulkPostPayload([
            'destinations' => [['social_account_id' => $foreign->id, 'content_type' => ContentType::XPost->value, 'meta' => []]],
        ]))
        ->assertUnprocessable();

    expect(Post::query()->count())->toBe(0);
});

test('an incomplete post is refused', function (array $overrides, string $field) {
    $this->actingAs($this->user)
        ->postJson(route('app.posts.bulk.store'), bulkPostPayload($overrides))
        ->assertUnprocessable()
        ->assertJsonValidationErrors($field);
})->with([
    'no key' => [['key' => null], 'key'],
    'no file' => [['media' => []], 'media'],
    'no channel' => [['destinations' => []], 'destinations'],
    'a status the page never sends' => [['status' => 'published'], 'status'],
]);

test('guests cannot reach the bulk page or save posts', function () {
    $this->get(route('app.posts.bulk.create'))->assertRedirect(route('login'));
    $this->postJson(route('app.posts.bulk.store'))->assertUnauthorized();
});

test('a video of the batch is scheduled as a trial reel', function () {
    $instagram = SocialAccount::factory()->create([
        'workspace_id' => $this->workspace->id,
        'platform' => Platform::InstagramFacebook,
    ]);
    $video = Media::factory()->stored()->temporaryUpload($this->workspace)->create([
        'type' => MediaType::Video,
        'mime_type' => 'video/mp4',
        'meta' => ['duration' => 20, 'width' => 1080, 'height' => 1920],
    ]);

    $this->actingAs($this->user)
        ->postJson(route('app.posts.bulk.store'), bulkPostPayload([
            'media' => [MediaItem::fromMedia($video)->toArray()],
            'destinations' => [[
                'social_account_id' => $instagram->id,
                'content_type' => ContentType::InstagramReel->value,
                'meta' => ['trial_graduation' => TrialGraduation::Performance->value, 'collaborators' => []],
            ]],
        ]))
        ->assertCreated();

    $post = Post::query()->sole();

    expect($post->content_type)->toBe(ContentType::InstagramReel)
        ->and($post->status)->toBe(Status::Scheduled)
        ->and(data_get($post->meta, 'trial_graduation'))->toBe(TrialGraduation::Performance->value);
});
