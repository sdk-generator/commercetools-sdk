<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class Carts extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/carts [operationId: get.by.projectKey.in-store.key={storeKey}.carts] */
    /**
     * Query Carts in Store
     *
     * Retrieves Carts in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\Get $query = null): \CommercetoolsSDK\DTOs\Cart\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/carts [operationId: head.by.projectKey.in-store.key={storeKey}.carts] */
    /**
     * Check if Cart exists in Store by Query Predicate
     *
     * Checks if one or more Carts exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any Carts match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/carts [operationId: post.by.projectKey.in-store.key={storeKey}.carts] */
    /**
     * Create Cart in Store
     *
     * Creates a Cart in a [Store](ctp:api:type:Store).
     *
     * Specific Error Codes:
     *
     * - [DiscountCodeNonApplicable](ctp:api:type:DiscountCodeNonApplicableError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     * - [CountryNotConfiguredInStore](ctp:api:type:CountryNotConfiguredInStoreError)
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method has a predicate that does not match the Cart.
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Cart's Store.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts $identifier, \CommercetoolsSDK\DTOs\Cart\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/carts/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.carts.by.ID] */
    /**
     * Delete Cart in Store by ID
     *
     * Deletes a Cart in a [Store](ctp:api:type:Store).
     *
     * If the Cart exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/carts/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.carts.by.ID] */
    /**
     * Get Cart in Store by ID
     *
     * Retrieves a Cart with the provided `id` in a [Store](ctp:api:type:Store).
     *
     * If the Cart exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * To ensure the Cart is up-to-date with current values (such as Prices and Discounts), use the [Recalculate](ctp:api:type:CartRecalculateAction) update action.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/carts/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.carts.by.ID] */
    /**
     * Check if Cart exists in Store by ID
     *
     * Checks if a Cart exists with the provided `id` in a Store. Returns a `200` status if the Cart exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/carts/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.carts.by.ID] */
    /**
     * Update Cart in Store by ID
     *
     * Updates a Cart in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/carts#update-actions).
     *
     * If the Cart exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\ByID $identifier, \CommercetoolsSDK\DTOs\Cart\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts::class)->postByID($identifier, $body, $query);
    }
}
