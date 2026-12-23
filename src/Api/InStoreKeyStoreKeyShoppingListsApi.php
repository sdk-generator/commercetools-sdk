<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, ShoppingList, ShoppingListDraft, ShoppingListPagedQueryResponse, ShoppingListUpdate
};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyInStoreKeyStoreKeyShoppingListsByIDResponse200Headers,
    GetByProjectKeyInStoreKeyStoreKeyShoppingListsResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyShoppingListsByIDResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyShoppingListsResponse201Headers
};
use \CommercetoolsSDK\Path\{IDProjectKeyStoreKeyPath5b87a46f, ProjectKeyStoreKeyPath};
use \CommercetoolsSDK\Query\{
    DataErasureExpandVersionQuery187d22d6, ExpandQuery0228d194, GetByProjectKeyInStoreKeyStoreKeyShoppingListsQuery,
    PostByProjectKeyInStoreKeyStoreKeyShoppingListsQuery, WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyShoppingListsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyShoppingListsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ProjectKeyStoreKeyPath $path,
        ?GetByProjectKeyInStoreKeyStoreKeyShoppingListsQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingListPagedQueryResponse {
        /** @var ShoppingListPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/shopping-lists',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_shopping_lists:' . $path->projectKey,
                        'view_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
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
        ProjectKeyStoreKeyPath $path,
        ?WhereQuery1fe1e1f6 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/shopping-lists',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_shopping_lists:' . $path->projectKey,
                        'view_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyInStoreKeyStoreKeyShoppingListsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        ProjectKeyStoreKeyPath $path,
        ShoppingListDraft $body,
        ?PostByProjectKeyInStoreKeyStoreKeyShoppingListsQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/shopping-lists',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_shopping_lists:' . $path->projectKey,
                        'manage_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [201 => ShoppingList::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyStoreKeyPath5b87a46f $path,
        DataErasureExpandVersionQuery187d22d6 $query,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/in-store/key={storeKey}/shopping-lists/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_shopping_lists:' . $path->projectKey,
                        'manage_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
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
     * @see GetByProjectKeyInStoreKeyStoreKeyShoppingListsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyStoreKeyPath5b87a46f $path,
        ?ExpandQuery0228d194 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/shopping-lists/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_shopping_lists:' . $path->projectKey,
                        'view_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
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
        IDProjectKeyStoreKeyPath5b87a46f $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/shopping-lists/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_shopping_lists:' . $path->projectKey,
                        'view_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyInStoreKeyStoreKeyShoppingListsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyStoreKeyPath5b87a46f $path,
        ShoppingListUpdate $body,
        ?ExpandQuery0228d194 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/shopping-lists/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_shopping_lists:' . $path->projectKey,
                        'manage_shopping_lists:' . $path->projectKey . ':' . $path->storeKey,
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
