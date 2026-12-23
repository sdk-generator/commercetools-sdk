<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Order, OrderUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyOrdersOrderNumberOrderNum79a1c7c7088572a9,
    PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyOrdersOrderNumberOrderNu29f5f8f3c3e868b7
};
use \CommercetoolsSDK\Path\AssociateIdBusinessUnitKeyOrderNumberProjectKeyPath;
use \CommercetoolsSDK\Query\ExpandQuery5747c32a;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AsAssociateInBusinessUnitKeyBusinessUnitKeyOrdersOrderNumberOrderNumberApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyOrdersOrderNumberOrderNum79a1c7c7088572a9::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyOrderNumberProjectKeyPath $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Order {
        /** @var Order $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/order-number={orderNumber}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Order::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyOrderNumberProjectKeyPath $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/order-number={orderNumber}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyOrdersOrderNumberOrderNu29f5f8f3c3e868b7::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyOrderNumberProjectKeyPath $path,
        OrderUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Order {
        /** @var Order $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/order-number={orderNumber}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Order::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
