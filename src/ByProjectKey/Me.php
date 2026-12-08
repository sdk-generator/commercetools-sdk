<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Me extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/me [operationId: delete.by.projectKey.me] */
    /**
     * Delete My Customer
     *
     * Deletes the Customer specified in the [customer:{id}](/scopes#internal-oauth) scope. Returns a `200` status if successful.
     */
    public static function delete(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Delete $query = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me::class)->delete($projectKey, $query);
    }

    /** GET /{projectKey}/me [operationId: get.by.projectKey.me] */
    /**
     * Get My Customer
     *
     * Returns a Customer for a given Query Predicate. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Customer exists for the given Query Predicate.
     * - If a Customer exists for the given Query Predicate, but does not have an `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Get $query = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me::class)->get($projectKey, $query);
    }

    /** POST /{projectKey}/me [operationId: post.by.projectKey.me] */
    /**
     * Update My Customer
     *
     * Updates the Customer specified in the [customer:{id}](/scopes#internal-oauth) scope. Returns a `200` status if successful.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\CustomerUpdate $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me::class)->post($projectKey, $body);
    }
}
