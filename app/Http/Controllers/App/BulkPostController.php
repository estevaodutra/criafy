<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Post\CreateBulkPost;
use App\Enums\Post\CreatedVia;
use App\Http\Requests\App\Post\StoreBulkPostRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class BulkPostController extends Controller
{
    public function create(Request $request): Response
    {
        $workspace = $request->user()->currentWorkspace;

        $this->authorize('createPost', $workspace);

        return Inertia::render('posts/Bulk', [
            'channelIds' => $workspace->socialAccounts()
                ->whereKey($request->collect('channels')->filter(fn (mixed $id): bool => Str::isUuid($id))->all())
                ->pluck('id')
                ->all(),
        ]);
    }

    public function store(StoreBulkPostRequest $request): JsonResponse
    {
        $postIds = CreateBulkPost::execute(
            $request->user()->currentWorkspace,
            $request->user(),
            $request->validated('key'),
            [
                ...$request->only(['status', 'content', 'media', 'scheduled_at', 'queue', 'destinations']),
                'created_via' => CreatedVia::Web,
            ],
        );

        return response()->json(['post_ids' => $postIds], HttpResponse::HTTP_CREATED);
    }
}
