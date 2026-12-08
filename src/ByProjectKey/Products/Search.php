<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Products;

final class Search extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/products/search [operationId: post.by.projectKey.products.search] */
    /**
     * Search Products
     *
     * If indexing is in progress or if Product Search is inactive, an [ObjectNotFound](ctp:api:type:ObjectNotFoundError) error is returned.
     * If inactive, you can [reactivate](/api/storefront-search-apis-overview#activate-the-product-search-api) it.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Product\Search\Request $body): \CommercetoolsSDK\DTOs\Product\PagedSearch\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products\Search::class)->post($projectKey, $body);
    }
}
