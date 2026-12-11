<?php

declare(strict_types=1);

namespace SdkTests;

use CommercetoolsSDK\Client;
use CommercetoolsSDK\Configuration;
use CommercetoolsSDK\Resources\ByProjectKey\Categories;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use SDKGenerator\Runtime\Security\{OAuth2Client, OAuth2ClientCredentials, OAuth2Endpoints, OAuth2Options, SecurityCredentials};

final class CategoryOAuthTest extends TestCase
{
    public function testListingCategoriesAcceptsOneProjectScopedCategoryPermission(): void
    {
        $scope = 'view_categories:fixture-project';
        $history = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'access_token' => 'fixture-token',
                'token_type' => 'Bearer',
                'expires_in' => 3600,
                'scope' => $scope,
            ], JSON_THROW_ON_ERROR)),
            new Response(200, ['Content-Type' => 'application/json'], '{"count":0,"total":0,"results":[]}'),
        ]));
        $stack->push(Middleware::history($history));
        $http = new HttpClient(['handler' => $stack]);

        $configuration = new Configuration();
        $configuration->baseUrl = 'https://api.example.test';
        $configuration->httpClient = $http;
        $configuration->securityCredentials = new SecurityCredentials([
            'oauth_2_0' => new OAuth2ClientCredentials(
                new OAuth2Endpoints('https://auth.example.test/token'),
                new OAuth2Client('fixture-client', 'fixture-secret'),
                new OAuth2Options(scopes: [$scope], http: $http),
            ),
        ]);

        $categories = Client::connect($configuration)->resource(Categories::class)->get('fixture-project');

        self::assertSame(0, $categories->total);
        self::assertCount(2, $history);
        self::assertSame('/fixture-project/categories', $history[1]['request']->getUri()->getPath());
        self::assertSame('Bearer fixture-token', $history[1]['request']->getHeaderLine('Authorization'));
    }
}
