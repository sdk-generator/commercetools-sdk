<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\BusinessUnits;

final class Search extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** HEAD /{projectKey}/business-units/search [operationId: head.by.projectKey.business-units.search] */
    /**
     * Check if Business Unit Search index exists
     *
     * Checks whether a search index of Business Units exists for a Project.
     * Returns a `200 OK` if an index exists; otherwise, returns a `409 Conflict`.
     */
    public static function head(string $projectKey): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\Search::class)->head($projectKey);
    }

    /** POST /{projectKey}/business-units/search [operationId: post.by.projectKey.business-units.search] */
    /**
     * Search Business Units
     *
     * If the initial indexing is in progress or the feature is inactive, A [SearchNotReady](ctp:api:type:SearchNotReadyError) error is returned. If inactive, you can [reactivate](/api/projects/business-unit-search#reactivate) it.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\BusinessUnit\Search\Request $body): \CommercetoolsSDK\DTOs\BusinessUnit\PagedSearch\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\Search::class)->post($projectKey, $body);
    }
}
