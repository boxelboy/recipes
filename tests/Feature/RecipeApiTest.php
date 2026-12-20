<?php

use App\Services\RecipeApi;
use Illuminate\Support\Facades\Http;

it('signs in and appends text to the memo content', function () {
    config([
        'services.recipe_api.username' => 'user@example.com',
        'services.recipe_api.password' => 'secret',
        'services.recipe_api.url' => 'https://api.example.test/api/v1/memos/1',
        'services.recipe_api.sign_in_url' => 'https://api.example.test/api/v1/auth/signin',
    ]);

    Http::fake([
        'https://api.example.test/api/v1/auth/signin' => Http::response(['token' => 'test-token'], 200),
        'https://api.example.test/api/v1/memos/1*' => function ($request) {
            if ($request->method() === 'GET') {
                return Http::response(['content' => 'Existing shopping'], 200);
            }

            return Http::response(['ok' => true], 200);
        },
    ]);

    $response = (new RecipeApi)->write('Hello from recipes');

    expect($response)->toBe(['ok' => true]);

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.example.test/api/v1/auth/signin'
            && $request['passwordCredentials']['username'] === 'user@example.com'
            && $request['passwordCredentials']['password'] === 'secret';
    });

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.example.test/api/v1/memos/1?updateMask=content'
            && $request->method() === 'PATCH'
            && $request->hasHeader('Authorization', 'Bearer test-token')
            && $request->hasHeader('Content-Type', 'application/json')
            && $request['content'] === "Existing shopping\n\nHello from recipes"
            && ! isset($request['state'])
            && ! isset($request['visibility']);
    });
});

it('reuses the token for subsequent writes', function () {
    config([
        'services.recipe_api.username' => 'user@example.com',
        'services.recipe_api.password' => 'secret',
        'services.recipe_api.url' => 'https://api.example.test/api/v1/memos/1',
        'services.recipe_api.sign_in_url' => 'https://api.example.test/api/v1/auth/signin',
    ]);

    Http::fake([
        'https://api.example.test/api/v1/auth/signin' => Http::response(['access_token' => 'test-token'], 200),
        'https://api.example.test/api/v1/memos/1*' => function ($request) {
            if ($request->method() === 'GET') {
                return Http::response(['content' => ''], 200);
            }

            return Http::response(['ok' => true], 200);
        },
    ]);

    $api = new RecipeApi;

    $api->write('First');
    $api->write('Second');

    Http::assertSentCount(5);

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.example.test/api/v1/auth/signin';
    });
});
