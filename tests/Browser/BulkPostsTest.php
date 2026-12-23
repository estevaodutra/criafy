<?php

declare(strict_types=1);

use App\Enums\Post\Status;
use App\Enums\PostPlatform\ContentType;
use App\Enums\SocialAccount\Platform;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;

/**
 * Signs in an admin with a LinkedIn channel and
 * returns it.
 */
function seedBulkPosts(): SocialAccount
{
    $user = User::factory()->create(['timezone' => 'UTC']);
    $workspace = Workspace::factory()->create(['user_id' => $user->id, 'account_id' => $user->account_id]);
    $workspace->members()->attach($user->id, membershipPivot('admin'));
    $user->update(['current_workspace_id' => $workspace->id]);
    subscribeAccount($user->account);
    connectAiTo($user);
    test()->actingAs($user);

    return SocialAccount::factory()->linkedin()->create(['workspace_id' => $workspace->id, 'timezone' => 'UTC']);
}

/**
 * Picks image files on the bulk page's hidden input.
 *
 * @param  list<string>  $names
 */
function pickBulkFiles(mixed $page, array $names): void
{
    $base64 = base64_encode((string) file_get_contents(base_path('tests/fixtures/crop-quadrants.png')));
    $list = json_encode($names, JSON_THROW_ON_ERROR);

    $page->script(<<<JS
        (() => {
            const bytes = Uint8Array.from(atob('{$base64}'), (character) => character.charCodeAt(0));
            const input = document.querySelector('[data-testid="bulk-file-input"]');
            const transfer = new DataTransfer();
            for (const name of {$list}) transfer.items.add(new File([bytes], name, { type: 'image/png' }));
            input.files = transfer.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        })();
    JS);
}

/** The selector of a field in the nth post of the list. */
function bulkPostField(int $position, string $testId): string
{
    return "[data-testid=\"bulk-post\"]:nth-of-type({$position}) [data-testid=\"{$testId}\"]";
}

test('files picked from the new post menu become one scheduled post each, a day apart', function () {
    $account = seedBulkPosts();

    $page = visit(route('app.posts.index'))->resize(1280, 900);
    waitFor($page, '@new-post-menu');
    $page->click('@new-post-menu');
    waitForOpen($page, '@new-post-menu-content');
    $page->click('@new-bulk-posts');
    waitFor($page, '@bulk-posts-page');
    waitForState($page, "@bulk-channel-{$account->id}", '!element.disabled');
    $page->click("@bulk-channel-{$account->id}");
    pickBulkFiles($page, ['Dica 10.png', 'Dica 2.png']);
    waitForCount($page, '@bulk-post', 2);
    $page->fill(bulkPostField(1, 'bulk-post-content'), 'Text of the second tip')
        ->fill(bulkPostField(2, 'bulk-post-content'), 'Text of the tenth tip');
    waitForState($page, '@bulk-schedule', '!element.disabled');
    $page->click('@bulk-schedule');
    waitForPath($page, route('app.posts.index', absolute: false));

    $posts = Post::query()->orderBy('scheduled_at')->get();

    expect($posts)->toHaveCount(2)
        ->and($posts->every(fn (Post $post): bool => $post->status === Status::Scheduled))->toBeTrue()
        ->and($posts[0]->content)->toContain('second tip')
        ->and($posts[1]->content)->toContain('tenth tip')
        ->and($posts[0]->scheduled_at->format('H:i'))->toBe('09:00')
        ->and($posts[1]->scheduled_at->equalTo($posts[0]->scheduled_at->addDay()))->toBeTrue();
    $page->assertNoJavaScriptErrors();
});

test('a refused post stays on the page with its reason and the others are saved', function () {
    $account = seedBulkPosts();

    $page = visit(route('app.posts.bulk.create', ['channels' => [$account->id]]))->resize(1280, 900);
    waitFor($page, '@bulk-posts-page');
    pickBulkFiles($page, ['one.png', 'two.png']);
    waitForCount($page, '@bulk-post', 2);
    $page->fill(bulkPostField(1, 'bulk-post-content'), str_repeat('a', 3100))
        ->fill(bulkPostField(2, 'bulk-post-content'), 'Short enough');
    waitForState($page, '@bulk-schedule', '!element.disabled');
    $page->click('@bulk-schedule');
    waitFor($page, '@bulk-post-errors');
    waitFor($page, '@bulk-post-saved');

    expect(Post::query()->count())->toBe(1);

    $page->fill(bulkPostField(1, 'bulk-post-content'), 'Fixed')
        ->click('@bulk-schedule');
    waitForPath($page, route('app.posts.index', absolute: false));

    expect(Post::query()->count())->toBe(2)
        ->and(Post::query()->distinct()->count('scheduled_at'))->toBe(2);
    $page->assertNoJavaScriptErrors();
});

test('leaving with files not saved yet asks first', function () {
    $account = seedBulkPosts();

    $page = visit(route('app.posts.bulk.create', ['channels' => [$account->id]]))->resize(1280, 900);
    waitFor($page, '@bulk-posts-page');
    pickBulkFiles($page, ['one.png']);
    waitForCount($page, '@bulk-post', 1);
    $page->click('@bulk-cancel');
    waitForOpen($page, '@bulk-discard-dialog');
    $page->click('@bulk-discard-cancel');
    waitForGone($page, '@bulk-discard-dialog');
    $page->assertPresent('@bulk-post')->click('@bulk-cancel');
    waitForOpen($page, '@bulk-discard-dialog');
    $page->click('@bulk-discard-confirm');
    waitForPath($page, route('app.posts.index', absolute: false));

    expect(Post::query()->count())->toBe(0);
    $page->assertNoJavaScriptErrors();
});

test('one choice makes the posts of every picked Instagram channel trial reels', function () {
    $linkedin = seedBulkPosts();
    $channels = SocialAccount::factory()->count(2)->sequence(
        ['platform' => Platform::InstagramFacebook],
        ['platform' => Platform::Instagram],
    )->create(['workspace_id' => $linkedin->workspace_id, 'timezone' => 'UTC']);
    [$first, $second] = $channels->all();

    $page = visit(route('app.posts.bulk.create', ['channels' => [$linkedin->id]]))->resize(1280, 900);
    waitFor($page, '@bulk-posts-page');
    waitForGone($page, '@bulk-trial-reel-section');
    $page->click("@bulk-channel-{$first->id}");
    waitFor($page, '@bulk-trial-reel-section');
    $page->click('@bulk-trial-reel-auto');
    waitFor($page, '@bulk-trial-reel-check');
    $page->click("@bulk-channel-{$second->id}");
    waitForState($page, "@bulk-options-{$second->id} [data-testid=\"instagram-trial-reel-SS_PERFORMANCE\"]", "element.dataset.state === 'checked'");

    $page->click('@bulk-trial-reel-off');
    waitForGone($page, '@instagram-trial-reel');
    $page->click('@bulk-trial-reel-manual');
    waitForCount($page, '@instagram-trial-reel-MANUAL[data-state="checked"]', 2);

    // The fixture is an image, which only a draft may hold as a reel.
    pickBulkFiles($page, ['one.png']);
    waitForCount($page, '@bulk-post', 1);
    waitForState($page, '@bulk-schedule', 'element.disabled');
    waitForState($page, '@bulk-save-drafts', '!element.disabled');
    $page->click('@bulk-save-drafts');
    waitForPath($page, route('app.posts.index', absolute: false));

    $posts = Post::query()->whereIn('social_account_id', $channels->pluck('id'))->get();

    expect($posts)->toHaveCount(2)
        ->and($posts->every(fn (Post $post): bool => $post->content_type === ContentType::InstagramReel))->toBeTrue()
        ->and($posts->every(fn (Post $post): bool => data_get($post->meta, 'trial_graduation') === 'MANUAL'))->toBeTrue();
    $page->assertNoJavaScriptErrors();
});
