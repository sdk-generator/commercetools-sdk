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
    GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsByIDResponse200Headers,
    GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsResponse200Headers,
    PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsByIDResponse200Headers,
    PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsResponse201Headers
};
use \CommercetoolsSDK\Path\{
    AssociateIdBusinessUnitKeyProjectKeyPath, IDAssociateIdBusinessUnitKeyProjectKeyPath0308b7a6
};
use \CommercetoolsSDK\Query\{
    DataErasureExpandVersionQueryd0a23a55, ExpandQueryb4ebdc73,
    GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsQuery, WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AsAssociateInBusinessUnitKeyBusinessUnitKeyShoppingListsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyProjectKeyPath $path,
        ?GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingListPagedQueryResponse {
        /** @var ShoppingListPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_shopping_lists:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ShoppingListPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyProjectKeyPath $path,
        ?WhereQuery1fe1e1f6 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists',
            path: $path,
            query: $query,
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
     * @see PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyProjectKeyPath $path,
        ShoppingListDraft $body,
        ?ExpandQueryb4ebdc73 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists',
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
            responses: [201 => ShoppingList::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndAssociateIdAndID(
        IDAssociateIdBusinessUnitKeyProjectKeyPath0308b7a6 $path,
        DataErasureExpandVersionQueryd0a23a55 $query,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/{ID}',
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
     * @see GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndAssociateIdAndID(
        IDAssociateIdBusinessUnitKeyProjectKeyPath0308b7a6 $path,
        ?ExpandQueryb4ebdc73 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/{ID}',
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

    public static function headByProjectKeyAndAssociateIdAndID(
        IDAssociateIdBusinessUnitKeyProjectKeyPath0308b7a6 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/{ID}',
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
     * @see PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndAssociateIdAndID(
        IDAssociateIdBusinessUnitKeyProjectKeyPath0308b7a6 $path,
        ShoppingListUpdate $body,
        ?ExpandQueryb4ebdc73 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/{ID}',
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
