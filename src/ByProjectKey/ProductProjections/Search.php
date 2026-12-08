<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductProjections;

final class Search extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-projections/search [operationId: get.by.projectKey.product-projections.search] */
    /**
     * Product Projection Search with GET
     *
     * This method appends query parameters to the URL.
     * The maximum allowed URL length is 8192 characters.
     * Exceeding this limit will result in URL truncation, potentially leading to unexpected results.
     * For funnel searches on Product Listing Pages, where users select multiple filters, we recommend the [POST](ctp:api:endpoint:/{projectKey}/product-projections/search:POST) method which passes the query parameters within the request body, avoiding URL length restrictions.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\Search\Get $query = null): \CommercetoolsSDK\DTOs\Product\ProjectionPagedSearch\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductProjections\Search::class)->get($projectKey, $query);
    }
}
