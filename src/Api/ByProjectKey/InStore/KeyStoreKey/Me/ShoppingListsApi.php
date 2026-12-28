<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey\Me;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, MyShoppingListDraft, MyShoppingListUpdate, ShoppingList, ShoppingListPagedQueryResponse
};
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\Post\Response201;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\{Get, Head, Post};
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID\{
    Delete, Get as ByIDGet, Post as ByIDPost
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ShoppingListsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ShoppingLists $path,
        string $scopeId,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingListPagedQueryResponse {
        /** @var ShoppingListPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/me/shopping-lists',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_shopping_lists:' . $path->projectKey,
                        'manage_my_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => ShoppingListPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        ShoppingLists $path,
        string $scopeId,
        ?Head $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/me/shopping-lists',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_shopping_lists:' . $path->projectKey,
                        'manage_my_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        ShoppingLists $path,
        MyShoppingListDraft $body,
        string $scopeId,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/me/shopping-lists',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_shopping_lists:' . $path->projectKey,
                        'manage_my_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [201 => ShoppingList::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        ByID $path,
        Delete $query,
        string $scopeId,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_shopping_lists:' . $path->projectKey,
                        'manage_my_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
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
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
        string $scopeId,
        ?ByIDGet $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                        'manage_my_shopping_lists:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => ShoppingList::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        ByID $path,
        string $scopeId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                        'manage_my_shopping_lists:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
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
    public static function postByProjectKeyAndID(
        ByID $path,
        MyShoppingListUpdate $body,
        string $scopeId,
        ?ByIDPost $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_shopping_lists:' . $path->projectKey,
                        'manage_my_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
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
