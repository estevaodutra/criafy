<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\SocialAccount\Platform;
use App\Support\Social\PendingConnection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

class InstagramUnifiedController extends SocialController
{
    protected Platform $platform = Platform::InstagramFacebook;

    private const string STATE_KEY = 'instagram_unified_oauth_state';

    public function connect(Request $request): Response
    {
        $this->ensurePlatformEnabled();
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('manageAccounts', $workspace);
        $this->rememberConnectSession($request, $workspace);

        $state = Str::random(48);
        $request->session()->put(self::STATE_KEY, $state);

        return Inertia::location('https://www.facebook.com/dialog/oauth?'.http_build_query([
            'client_id' => config('services.instagram_unified.client_id'),
            'config_id' => config('services.instagram_unified.config_id'),
            'redirect_uri' => route('app.social.instagram-unified.callback'),
            'response_type' => 'code',
            'override_default_response_type' => 'true',
            'display' => 'popup',
            'prompt' => 'login',
            'state' => $state,
        ], encoding_type: PHP_QUERY_RFC3986));
    }

    public function callback(Request $request): RedirectResponse
    {
        $state = $request->session()->pull(self::STATE_KEY);
        $returnedState = $request->query('state');

        abort_unless(is_string($state) && is_string($returnedState) && hash_equals($state, $returnedState), 403);

        $workspace = $this->connectWorkspace($request);
        $code = $request->query('code');

        if (! is_string($code) || $code === '') {
            return $this->failConnection('error_connecting');
        }

        try {
            $graph = $this->graphApi();
            $clientId = (string) config('services.instagram_unified.client_id');
            $secret = (string) config('services.instagram_unified.client_secret');
            $http = Http::acceptJson()->connectTimeout(5)->timeout(10);
            $token = $http->get("{$graph}/oauth/access_token", [
                'client_id' => $clientId,
                'client_secret' => $secret,
                'redirect_uri' => route('app.social.instagram-unified.callback'),
                'code' => $code,
            ])->throw()->json('access_token');

            if (! is_string($token) || $token === '') {
                return $this->failConnection('error_connecting');
            }

            $grant = $http->withToken($clientId.'|'.$secret)
                ->get("{$graph}/debug_token", ['input_token' => $token])->throw()->json('data');

            if (data_get($grant, 'is_valid') !== true || (string) data_get($grant, 'app_id') !== $clientId) {
                return $this->failConnection('error_connecting');
            }

            $scopes = (array) data_get($grant, 'scopes', []);
            if (array_diff(['instagram_basic', 'instagram_content_publish'], $scopes) !== []) {
                return $this->failConnection(self::MISSING_PUBLISH_PERMISSION);
            }

            $expiresAt = (int) data_get($grant, 'expires_at', 0);
            $identities = [];
            $cursor = null;

            // Rebuild each request against the configured Graph host rather than following paging URLs.
            for ($page = 0; $page < 10; $page++) {
                $query = ['fields' => 'id,username,name,profile_picture_url', 'limit' => 50];
                if ($cursor !== null) {
                    $query['after'] = $cursor;
                }

                $result = $http->withToken($token)->get("{$graph}/me/assigned_instagram_accounts", $query)->throw()->json();

                if (! is_array(data_get($result, 'data'))) {
                    throw new RuntimeException('Missing assigned Instagram accounts.');
                }

                foreach ($result['data'] as $account) {
                    $id = (string) data_get($account, 'id');
                    if ($id === '') {
                        continue;
                    }
                    $username = data_get($account, 'username');
                    $name = data_get($account, 'name') ?: $username ?: $id;
                    $identities[$id] = PendingConnection::identity(
                        $this->platform,
                        $id,
                        $name,
                        $username,
                        data_get($account, 'profile_picture_url'),
                        $this->platform->identityType()->value,
                        [
                            'username' => $username,
                            'display_name' => $name,
                            'access_token' => $token,
                            'refresh_token' => null,
                            'token_expires_at' => $expiresAt > 0 ? now()->setTimestamp($expiresAt) : null,
                            'scopes' => $scopes,
                            'meta' => ['instagram_unified' => true],
                        ],
                    );
                }

                if (blank(data_get($result, 'paging.next'))) {
                    return $identities === []
                        ? $this->failConnection('no_facebook_instagram_pages')
                        : $this->offerIdentities($workspace, array_values($identities), $this->reconnectAccount($workspace));
                }

                $nextCursor = data_get($result, 'paging.cursors.after');
                if (! is_string($nextCursor) || $nextCursor === '' || $nextCursor === $cursor) {
                    break;
                }
                $cursor = $nextCursor;
            }

            return $this->failConnection('pages_read_incomplete');
        } catch (\Exception $exception) {
            // HTTP exception messages can include the request or response with credentials.
            Log::warning('Instagram Unified Login callback failed', ['exception_type' => $exception::class]);

            return $this->failConnection('error_connecting');
        }
    }
}
