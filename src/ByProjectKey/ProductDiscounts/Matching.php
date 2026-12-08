<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductDiscounts;

final class Matching extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/product-discounts/matching [operationId: post.by.projectKey.product-discounts.matching] */
    /**
     * Get Matching ProductDiscount
     *
     * This endpoint can be used to simulate which Product Discounts would be applied if a specified Product Variant had a specified Price.
     * Given Product and Product Variant IDs and a Price, this endpoint will return the [ProductDiscount](ctp:api:type:ProductDiscount) that would have been applied to that Price.
     *
     * If a Product Discount could not be found that could be applied to the Price of a Product Variant, a [NoMatchingProductDiscountFound](ctp:api:type:NoMatchingProductDiscountFoundError) error is returned.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Product\DiscountMatchQuery $body): \CommercetoolsSDK\DTOs\Product\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts\Matching::class)->post($projectKey, $body);
    }
}
