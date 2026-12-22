<?php

declare(strict_types=1);

namespace App\Actions\Post;

use App\Exceptions\Post\QueueBusyException;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

class CreateBulkPost
{
    private const LOCK_SECONDS = 120;

    private const WAIT_SECONDS = 10;

    /**
     * Saves one post of a bulk upload. The page sends them one by one and tries again when an
     * answer is lost, so a key that was already saved returns its posts instead of creating them
     * twice.
     *
     * @param  array<string, mixed>  $composition
     * @return list<string>
     */
    public static function execute(Workspace $workspace, User $user, string $key, array $composition): array
    {
        $cacheKey = "bulk-post:{$workspace->id}:{$user->id}:{$key}";

        try {
            return Cache::lock("{$cacheKey}:lock", self::LOCK_SECONDS)->block(
                self::WAIT_SECONDS,
                function () use ($workspace, $user, $composition, $cacheKey): array {
                    $savedIds = Cache::get($cacheKey);

                    if (filled($savedIds)) {
                        return $savedIds;
                    }

                    $postIds = CreatePosts::execute($workspace, $user, $composition)->pluck('id')->all();

                    Cache::put($cacheKey, $postIds, now()->addDay());

                    return $postIds;
                },
            );
        } catch (LockTimeoutException) {
            throw new QueueBusyException;
        }
    }
}
