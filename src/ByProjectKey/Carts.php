<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Carts extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/carts [operationId: get.by.projectKey.carts] */
    /**
     * Query Carts
     *
     * Retrieves Carts in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\Get $query = null): \CommercetoolsSDK\DTOs\Cart\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/carts [operationId: head.by.projectKey.carts] */
    /**
     * Check if Cart exists by Query Predicate
     *
     * Checks if one or more Carts exist for the provided query predicate. Returns a `200` status if any Carts match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/carts [operationId: post.by.projectKey.carts] */
    /**
     * Create Cart
     *
     * Creates a Cart in the Project.
     *
     * When using [InventoryMode](ctp:api:type:InventoryMode) `ReserveOnCart`:
     * - If only some Line Items can be reserved, the Cart creation succeeds, however, the items that could not be reserved are removed and reservation warnings are returned in the response.
     * - If none of the Line Items can be reserved, the Cart creation fails with an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     *
     * Specific Error Codes:
     *
     * - [DiscountCodeNonApplicable](ctp:api:type:DiscountCodeNonApplicableError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method has a predicate that does not match the Cart.
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Cart's Store.
     *     - The referenced Shipping Method is scoped to a Store, but the Cart does not belong to a Store.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Cart\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/carts/{ID} [operationId: delete.by.projectKey.carts.by.ID] */
    /**
     * Delete Cart by ID
     *
     * Deletes a Cart in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/carts/{ID} [operationId: get.by.projectKey.carts.by.ID] */
    /**
     * Get Cart by ID
     *
     * Retrieves a Cart with the provided `id`.
     * To ensure the Cart is up-to-date with current values (such as Prices and Discounts), use the [Recalculate](ctp:api:type:CartRecalculateAction) update action.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/carts/{ID} [operationId: head.by.projectKey.carts.by.ID] */
    /**
     * Check if Cart exists by ID
     *
     * Checks if a Cart exists for the provided `id`. Returns a `200` status if the Cart exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts::class)->headByID($identifier);
    }

    /** POST /{projectKey}/carts/{ID} [operationId: post.by.projectKey.carts.by.ID] */
    /**
     * Update Cart by ID
     *
     * Updates a Cart in the Project using one or more [update actions](/api/projects/carts#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\ByID $identifier, \CommercetoolsSDK\DTOs\Cart\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts::class)->postByID($identifier, $body, $query);
    }
}
