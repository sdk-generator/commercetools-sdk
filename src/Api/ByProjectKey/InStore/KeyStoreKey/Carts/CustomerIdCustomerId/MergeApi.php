<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Cart, ErrorResponse, MergeCartDraft};
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId\Merge;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MergeApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        Merge $path,
        MergeCartDraft $body,
        ?Connector $connector = null,
    ): Cart {
        /** @var Cart $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/carts/customer-id={customerId}/merge',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                        'manage_orders:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => Cart::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
