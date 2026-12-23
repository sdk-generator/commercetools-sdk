<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, MyShoppingListDraft, MyShoppingListUpdate, ShoppingList, ShoppingListPagedQueryResponse
};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyInStoreKeyStoreKeyMeShoppingListsByIDResponse200Headers,
    GetByProjectKeyInStoreKeyStoreKeyMeShoppingListsResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyMeShoppingListsByIDResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyMeShoppingListsResponse201Headers
};
use \CommercetoolsSDK\Path\{IDProjectKeyStoreKeyPath5b87a46f, ProjectKeyStoreKeyPath};
use \CommercetoolsSDK\Query\{
    DataErasureExpandVersionQuery187d22d6, ExpandQuery0228d194,
    VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQuery55f42e58, WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyMeShoppingListsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyMeShoppingListsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ProjectKeyStoreKeyPath $path,
        string $scopeId,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQuery55f42e58 $query = null,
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
        ProjectKeyStoreKeyPath $path,
        string $scopeId,
        ?WhereQuery1fe1e1f6 $query = null,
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
     * @see PostByProjectKeyInStoreKeyStoreKeyMeShoppingListsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        ProjectKeyStoreKeyPath $path,
        MyShoppingListDraft $body,
        string $scopeId,
        ?ExpandQuery0228d194 $query = null,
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
        IDProjectKeyStoreKeyPath5b87a46f $path,
        DataErasureExpandVersionQuery187d22d6 $query,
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
     * @see GetByProjectKeyInStoreKeyStoreKeyMeShoppingListsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyStoreKeyPath5b87a46f $path,
        string $scopeId,
        ?ExpandQuery0228d194 $query = null,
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
        IDProjectKeyStoreKeyPath5b87a46f $path,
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
     * @see PostByProjectKeyInStoreKeyStoreKeyMeShoppingListsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyStoreKeyPath5b87a46f $path,
        MyShoppingListUpdate $body,
        string $scopeId,
        ?ExpandQuery0228d194 $query = null,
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
