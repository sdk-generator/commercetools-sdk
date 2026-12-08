<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Orders;

final class Search extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** HEAD /{projectKey}/orders/search [operationId: head.by.projectKey.orders.search] */
    /**
     * Checks whether a search index for the Project's Orders exists.
     * Returns a `200` status if the index exists, or a `404` status otherwise.
     */
    public static function head(string $projectKey): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Search::class)->head($projectKey);
    }

    /** POST /{projectKey}/orders/search [operationId: post.by.projectKey.orders.search] */
    /**
     * Search Orders
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Order\Search\Request $body): \CommercetoolsSDK\DTOs\Order\PagedSearch\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Search::class)->post($projectKey, $body);
    }
}
