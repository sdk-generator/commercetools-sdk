<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class ActiveCart extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/active-cart [operationId: get.by.projectKey.me.active-cart] */
    /**
     * Get My active Cart
     *
     * Retrieves the Customer's most recently modified [active Cart](ctp:api:type:CartState). Returns a `200` status if successful.
     *
     * Carts with `Merchant` or `Quote` [CartOrigin](ctp:api:type:CartOrigin) are ignored.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no active Cart exists.
     * - If an active Cart exists but does not have a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ActiveCart\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ActiveCart::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/me/active-cart [operationId: head.by.projectKey.me.active-cart] */
    /**
     * Check if My active Cart exists by Query Predicate
     *
     * Checks if an active Cart exists. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no active Cart exists.
     * - If an active Cart exists but does not have a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function head(string $projectKey): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ActiveCart::class)->head($projectKey);
    }
}
