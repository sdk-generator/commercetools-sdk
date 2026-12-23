<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ShoppingList, ShoppingListUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsKeyKeyResponse200Headers,
    PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\AssociateIdBusinessUnitKeyKeyProjectKeyPath01e9bc77;
use \CommercetoolsSDK\Query\{DataErasureExpandVersionQueryd0a23a55, ExpandQueryb4ebdc73};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AsAssociateInBusinessUnitKeyBusinessUnitKeyShoppingListsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyKeyProjectKeyPath01e9bc77 $path,
        DataErasureExpandVersionQueryd0a23a55 $query,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/key={key}',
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
     * @see GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyKeyProjectKeyPath01e9bc77 $path,
        ?ExpandQueryb4ebdc73 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/key={key}',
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

    public static function headByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyKeyProjectKeyPath01e9bc77 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/key={key}',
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
     * @see PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyShoppingListsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyKeyProjectKeyPath01e9bc77 $path,
        ShoppingListUpdate $body,
        ?ExpandQueryb4ebdc73 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShoppingList {
        /** @var ShoppingList $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/key={key}',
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
