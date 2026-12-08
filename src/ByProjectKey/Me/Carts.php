<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class Carts extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/carts [operationId: get.by.projectKey.me.carts] */
    /**
     * Query My Carts
     *
     * Retrieves Carts for the authenticated Customer or anonymous user.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Carts\Get $query = null): \CommercetoolsSDK\DTOs\Cart\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Carts::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/me/carts [operationId: head.by.projectKey.me.carts] */
    /**
     * Check if My Cart exists by Query Predicate
     *
     * Checks if a Cart exists that matches a given Query Predicate and contains either a matching `customerId` or `anonymousId`. Returns a `200` status if the Cart exists, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Carts\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Carts::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/me/carts [operationId: post.by.projectKey.me.carts] */
    /**
     * Create My Cart
     *
     * Creates a Cart for the Customer or anonymous user. The `customerId` or `anonymousId` field on the Cart is automatically set based on the [customer:{id}](/scopes#internal-oauth) or [anonymous_id:{id}](/scopes#internal-oauth) scope.
     *
     * Specific Error Codes:
     *
     * - [DiscountCodeNonApplicable](ctp:api:type:DiscountCodeNonApplicableError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\CartDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Carts\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Carts::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/me/carts/{ID} [operationId: delete.by.projectKey.me.carts.by.ID] */
    /**
     * Delete My Cart by ID
     *
     * Deletes the Cart for a given `id`. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Cart exists with the provided `id`.
     * - If the Cart exists but does not have a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Carts\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Carts::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/me/carts/{ID} [operationId: get.by.projectKey.me.carts.by.ID] */
    /**
     * Get My Cart by ID
     *
     * Returns a Cart for a given `id`. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Cart exists with the provided `id`.
     * - If the Cart exists but does not have a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Carts\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Carts::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/me/carts/{ID} [operationId: head.by.projectKey.me.carts.by.ID] */
    /**
     * Check if My Cart exists by ID
     *
     * Checks if a Cart exists with the provided `id`. Returns a `200` status if the Cart exists.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Cart exists with the provided `id`.
     * - If the Cart exists but does not have a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Carts\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Carts::class)->headByID($identifier);
    }

    /** POST /{projectKey}/me/carts/{ID} [operationId: post.by.projectKey.me.carts.by.ID] */
    /**
     * Update My Cart by ID
     *
     * Updates the Cart for a given `id`. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Cart exists with the provided `id`.
     * - If the Cart exists but does not have a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Carts\ByID $identifier, \CommercetoolsSDK\DTOs\My\CartUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Carts\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Carts::class)->postByID($identifier, $body, $query);
    }
}
