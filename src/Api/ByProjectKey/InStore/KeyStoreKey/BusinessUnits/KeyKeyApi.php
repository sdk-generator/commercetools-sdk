<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey\BusinessUnits;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{BusinessUnitUpdate, Company, Division, ErrorResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey\{Delete, Get, Post};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;

final class KeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyKey $path,
        Delete $query,
        ?Connector $connector = null,
    ): Company|Division {
        /** @var Company|Division $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/in-store/key={storeKey}/business-units/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_business_units:' . $path->projectKey,
                        'manage_business_units:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => new Discriminator('unitType', ['Company' => Company::class, 'Division' => Division::class]), 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyKey $path,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Company|Division {
        /** @var Company|Division $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/business-units/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_business_units:' . $path->projectKey,
                        'view_business_units:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => new Discriminator('unitType', ['Company' => Company::class, 'Division' => Division::class]), 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyKey $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/business-units/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_business_units:' . $path->projectKey,
                        'view_business_units:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyKey $path,
        BusinessUnitUpdate $body,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Company|Division {
        /** @var Company|Division $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/business-units/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_business_units:' . $path->projectKey,
                        'manage_business_units:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => new Discriminator('unitType', ['Company' => Company::class, 'Division' => Division::class]), 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
