<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\ProductDiscounts;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, NoMatchingProductDiscountFoundError, ProductDiscount, ProductDiscountMatchQuery
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MatchingApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        string $projectKey,
        ProductDiscountMatchQuery $body,
        ?Connector $connector = null,
    ): ProductDiscount {
        /** @var ProductDiscount $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/product-discounts/matching',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_product_discounts:' . $projectKey,
                        'view_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductDiscount::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => NoMatchingProductDiscountFoundError::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
