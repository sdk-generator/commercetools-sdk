<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class TaxCategories extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/tax-categories [operationId: get.by.projectKey.tax-categories] */
    /**
     * Query TaxCategories
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\TaxCategories\Get $query = null): \CommercetoolsSDK\DTOs\TaxCategory\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/tax-categories [operationId: head.by.projectKey.tax-categories] */
    /**
     * Check if TaxCategory exists by Query Predicate
     *
     * Checks if one or more Tax Categories exist for the provided query predicate. Returns a `200` status if any TaxCategories match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\TaxCategories\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/tax-categories [operationId: post.by.projectKey.tax-categories] */
    /**
     * Create TaxCategory
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\TaxCategory\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\TaxCategories\Post $query = null): \CommercetoolsSDK\DTOs\TaxCategory
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/tax-categories/{ID} [operationId: delete.by.projectKey.tax-categories.by.ID] */
    /**
     * Delete TaxCategory by ID
     *
     * If the TaxCategory is referenced by a resource, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\TaxCategories\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\TaxCategory
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/tax-categories/{ID} [operationId: get.by.projectKey.tax-categories.by.ID] */
    /**
     * Get TaxCategory by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\TaxCategories\ByID\Get $query = null): \CommercetoolsSDK\DTOs\TaxCategory
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/tax-categories/{ID} [operationId: head.by.projectKey.tax-categories.by.ID] */
    /**
     * Check if TaxCategory exists by ID
     *
     * Checks if a TaxCategory exists with the provided `id`. Returns a `200` status if the TaxCategory exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories::class)->headByID($identifier);
    }

    /** POST /{projectKey}/tax-categories/{ID} [operationId: post.by.projectKey.tax-categories.by.ID] */
    /**
     * Update TaxCategory by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\ByID $identifier, \CommercetoolsSDK\DTOs\TaxCategory\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\TaxCategories\ByID\Post $query = null): \CommercetoolsSDK\DTOs\TaxCategory
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories::class)->postByID($identifier, $body, $query);
    }
}
