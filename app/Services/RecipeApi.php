<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RecipeApi
{
    private ?string $token = null;

    public function __construct(
        private ?string $username = null,
        private ?string $password = null,
        private ?string $url = null,
        private ?string $signInUrl = null,
    ) {
        $config = config('services.recipe_api', []);

        $this->username ??= $config['username'] ?? null;
        $this->password ??= $config['password'] ?? null;
        $this->url ??= $config['url'] ?? null;
        $this->signInUrl ??= $config['sign_in_url'] ?? null;
    }

    /**
     * Sign in (if needed) and append the given text to the memo's content.
     *
     * UseMemos UpdateMemo replaces the fields listed in updateMask, so we fetch the
     * existing memo content first and patch only `content` with the combined text.
     *
     * @return mixed The decoded JSON response from the API.
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    public function write(string $text, bool $append = true): mixed
    {
        $token = $this->token();
        $url = (string) $this->url;
        $content = $text;

        if ($append) {
            $existing = Http::withToken($token)
                ->acceptJson()
                ->get($url)
                ->throw()
                ->json('content');

            $existing = is_string($existing) ? trim($existing) : '';
            $content = $existing === '' ? $text : $existing."\n\n".$text;
        }

        $response = Http::withToken($token)
            ->acceptJson()
            ->asJson()
            ->patch($url.'?updateMask=content', [
                'content' => $content,
            ])
            ->throw();

        return $response->json();
    }

    /**
     * Authenticate against the API and store the access token.
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    public function signIn(): string
    {
        $response = Http::acceptJson()
            ->asJson()
            ->post((string) $this->signInUrl, [
                'passwordCredentials' => [
                    'username' => $this->username,
                    'password' => $this->password,
                ],
            ])
            ->throw();

        $token = $response->json('token')
            ?? $response->json('access_token')
            ?? $response->json('id_token')
            ?? $response->json('jwt')
            ?? $response->json('accessToken')
            ?? $response->json('data.token')
            ?? $response->json('data.access_token')
            ?? $response->header('Authorization')
            ?? $response->header('X-Auth-Token');

        if (is_string($token) && str_starts_with(strtolower($token), 'bearer ')) {
            $token = trim(substr($token, 7));
        }

        if (! is_string($token) || $token === '') {
            $json = $response->json();
            $keys = is_array($json) ? implode(', ', array_keys($json)) : get_debug_type($json);

            throw new RuntimeException('API sign-in succeeded but no token was returned. Response keys: ['.$keys.'].');
        }

        $this->token = $token;

        return $this->token;
    }

    private function token(): string
    {
        if (is_string($this->token) && $this->token !== '') {
            return $this->token;
        }

        return $this->signIn();
    }
}
