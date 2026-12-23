<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Cart, ErrorResponse, MergeCartDraft};
use \CommercetoolsSDK\Path\CustomerIdProjectKeyPath5286cc3f;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CartsCustomerIdCustomerIdMergeApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        CustomerIdProjectKeyPath5286cc3f $path,
        MergeCartDraft $body,
        ?Connector $connector = null,
    ): Cart {
        /** @var Cart $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/carts/customer-id={customerId}/merge',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Cart::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
