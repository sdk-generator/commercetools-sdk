<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Me;

final class Carts extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/me/carts [operationId: get.by.projectKey.in-store.key={storeKey}.me.carts] */
    /**
     * Query My Carts in Store
     *
     * Retrieves Carts for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\Carts $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\Carts\Get $query = null): \CommercetoolsSDK\DTOs\Cart\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\Carts::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/me/carts [operationId: head.by.projectKey.in-store.key={storeKey}.me.carts] */
    /**
     * Check if My Cart exists in Store by Query Predicate
     *
     * Checks if a Cart exists for a Store that matches the given Query Predicate, and contains a matching `customerId` or `anonymousId`. Returns a `200` status if any Carts match these conditions, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\Carts $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\Carts\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\Carts::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/me/carts [operationId: post.by.projectKey.in-store.key={storeKey}.me.carts] */
    /**
     * Create My Cart in Store
     *
     * Creates a Cart in a Store for the Customer or anonymous user. The `customerId` or `anonymousId` field on the Cart is automatically set based on the [customer:{id}](/scopes#internal-oauth) or [anonymous_id:{id}](/scopes#internal-oauth) scope.
     *
     * The `store` field in the created [Cart](ctp:api:type:Cart) is set to the Store specified by the `storeKey` path parameter.
     *
     * Specific Error Codes:
     *
     * - [CountryNotConfiguredInStore](ctp:api:type:CountryNotConfiguredInStoreError)
     * - [DiscountCodeNonApplicable](ctp:api:type:DiscountCodeNonApplicableError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\Carts $identifier, \CommercetoolsSDK\DTOs\My\CartDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\Carts\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\Carts::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/me/carts/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.me.carts.by.ID] */
    /**
     * Delete My Cart in Store by ID
     *
     * Deletes the Cart for a given `id` in a Store. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Cart exists in the Store for the given `id`.
     * - If the Cart exists in the Project but does not belong to a Store, or the Cart's `store` field references a different Store.
     * - If the Cart exists in the Project but does not have either a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\Carts\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\Carts::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/me/carts/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.me.carts.by.ID] */
    /**
     * Get My Cart in Store by ID
     *
     * Returns a Cart for a given `id` in a Store. Returns a `200` status if the Cart exists.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Cart exists in the Store for the given `id`.
     * - If the Cart exists but does not belong to a Store, or the Cart's `store` field references a different Store.
     * - If the Cart exists but does not have either a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\Carts\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\Carts::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/me/carts/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.me.carts.by.ID] */
    /**
     * Check if My Cart exists in Store by ID
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\Carts\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\Carts::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/me/carts/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.me.carts.by.ID] */
    /**
     * Update My Cart in Store by ID
     *
     * Updates the Cart for a given `id` in a Store. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Cart exists in the Store for the given `id`.
     * - If the Cart exists but does not belong to a Store, or the Cart's `store` field references a different Store.
     * - If the Cart exists but does not have either a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\Carts\ByID $identifier, \CommercetoolsSDK\DTOs\My\CartUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\Carts\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\Carts::class)->postByID($identifier, $body, $query);
    }
}
