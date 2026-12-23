<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ShoppingList, ShoppingListUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyShoppingListsKeyKeyResponse200Headers, PostByProjectKeyShoppingListsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPathe387e37c;
use \CommercetoolsSDK\Query\{DataErasureExpandVersionQuery187d22d6, ExpandQuery0228d194};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ShoppingListsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPathe387e37c $path,
        DataErasureExpandVersionQuery187d22d6 $query,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/shopping-lists/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_shopping_lists:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ShoppingList::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyShoppingListsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathe387e37c $path,
        ?ExpandQuery0228d194 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/shopping-lists/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_shopping_lists:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ShoppingList::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPathe387e37c $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/shopping-lists/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_shopping_lists:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyShoppingListsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPathe387e37c $path,
        ShoppingListUpdate $body,
        ?ExpandQuery0228d194 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/shopping-lists/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_shopping_lists:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ShoppingList::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
