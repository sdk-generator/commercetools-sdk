<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers;

final class Search extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** HEAD /{projectKey}/customers/search [operationId: head.by.projectKey.customers.search] */
    /**
     * Check if Customer Search index exists
     *
     * Checks whether a search index of Customers exists for a Project.
     * Returns a `200 OK` if an index exists; otherwise, returns a `409 Conflict`.
     */
    public static function head(string $projectKey): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\Search::class)->head($projectKey);
    }

    /** POST /{projectKey}/customers/search [operationId: post.by.projectKey.customers.search] */
    /**
     * Search Customers
     *
     * If the initial indexing is in progress or the feature is inactive, a [SearchNotReady](ctp:api:type:SearchNotReadyError) error is returned.
     * If inactive, you can [reactivate](/api/customers-apis-overview#reactivate) it.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Customer\Search\Request $body): \CommercetoolsSDK\DTOs\Customer\PagedSearch\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\Search::class)->post($projectKey, $body);
    }
}
