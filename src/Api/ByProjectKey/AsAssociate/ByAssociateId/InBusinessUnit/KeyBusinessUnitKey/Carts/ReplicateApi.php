<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Cart, ErrorResponse, ReplicaCartDraft};
use \CommercetoolsSDK\Path\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\Replicate;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ReplicateApi extends CommercetoolsSDK
{
    public static function postByProjectKeyAndAssociateId(
        Replicate $path,
        ReplicaCartDraft $body,
        ?Connector $connector = null,
    ): Cart {
        /** @var Cart $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/replicate',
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
            responses: [201 => Cart::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
