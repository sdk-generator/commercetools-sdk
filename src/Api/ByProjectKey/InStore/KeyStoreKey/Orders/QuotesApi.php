<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey\Orders;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Order, OrderFromQuoteDraft};
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Orders\Quotes;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class QuotesApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        Quotes $path,
        OrderFromQuoteDraft $body,
        ?Connector $connector = null,
    ): Order {
        /** @var Order $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/orders/quotes',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_quotes:' . $path->projectKey,
                        'manage_quotes:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [201 => Order::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
