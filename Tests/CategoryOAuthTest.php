<?php

declare(strict_types=1);

namespace SdkTests;

use \CommercetoolsSDK\Api\ByProjectKey\CategoriesApi;
use \GuzzleHttp\Psr7\Response;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\RequestInterface;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKClient\Authentication\OAuth2\ClientCredentials;
use \SDKClient\Transport\Transport;
use \SDKRuntime\Connector;

final class CategoryOAuthTest extends TestCase
{
    public function testListingCategoriesAcceptsOneProjectScopedCategoryPermission(): void
    {
        $scope = 'view_categories:fixture-project';
        $transport = $this->createMock(Transport::class);
        $transport->expects($this->exactly(2))->method('send')
            ->willReturnCallback(static function (RequestInterface $request) use ($scope): Response {
                $headers = ['Content-Type' => 'application/json'];
                if ($request->getMethod() === 'POST') {
                    self::assertSame('https://auth.example.test/token', (string) $request->getUri());
                    parse_str((string) $request->getBody(), $fields);
                    self::assertSame('client_credentials', $fields['grant_type']);
                    self::assertSame($scope, $fields['scope']);

                    return new Response(200, $headers, json_encode([
                        'access_token' => 'fixture-token',
                        'token_type' => 'Bearer',
                        'expires_in' => 3600,
                        'scope' => $scope,
                    ], JSON_THROW_ON_ERROR));
                }

                self::assertSame('GET', $request->getMethod());
                self::assertSame('https://api.example.test/fixture-project/categories', (string) $request->getUri());
                self::assertSame('Bearer fixture-token', $request->getHeaderLine('Authorization'));

                return new Response(200, $headers, '{"count":0,"total":0,"results":[]}');
            });

        $provider = new ClientCredentials(
            'https://auth.example.test/token',
            'fixture-client',
            'fixture-secret',
            scopes: [$scope],
            transport: $transport,
        );
        $connector = new Connector(
            'https://api.example.test',
            http_errors: true,
            transport: $transport,
            security: new Security(['oauth_2_0' => new Bearer($provider)]),
        );

        $categories = CategoriesApi::getByProjectKey('fixture-project', connector: $connector);
        self::assertSame(0, $categories->total);
    }
}
