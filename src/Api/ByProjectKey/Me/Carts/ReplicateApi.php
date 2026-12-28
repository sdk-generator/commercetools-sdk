<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Me\Carts;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Cart, ErrorResponse, ReplicaMyCartDraft};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ReplicateApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        string $projectKey,
        ReplicaMyCartDraft $body,
        string $scopeId,
        ?Connector $connector = null,
    ): Cart {
        /** @var Cart $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/carts/replicate',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_orders:' . $projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [201 => Cart::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
