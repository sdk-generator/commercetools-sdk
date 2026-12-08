<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ShippingMethods extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/shipping-methods [operationId: get.by.projectKey.shipping-methods] */
    /**
     * Query ShippingMethods
     *
     * Retrieves all ShippingMethods in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\Get $query = null): \CommercetoolsSDK\DTOs\ShippingMethod\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/shipping-methods [operationId: head.by.projectKey.shipping-methods] */
    /**
     * Check if ShippingMethod exists by Query Predicate
     *
     * Checks if one or more ShippingMethods exist for the provided query predicate. Returns a `200 OK` status if any ShippingMethods match the query predicate or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/shipping-methods [operationId: post.by.projectKey.shipping-methods] */
    /**
     * Create ShippingMethod
     *
     * Creates a ShippingMethod in the Project.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\ShippingMethod\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\Post $query = null): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/shipping-methods/{ID} [operationId: delete.by.projectKey.shipping-methods.by.ID] */
    /**
     * Delete ShippingMethod by ID
     *
     * Deletes a ShippingMethod in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/shipping-methods/{ID} [operationId: get.by.projectKey.shipping-methods.by.ID] */
    /**
     * Get ShippingMethod by ID
     *
     * Retrieves a ShippingMethod with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\ByID\Get $query = null): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/shipping-methods/{ID} [operationId: head.by.projectKey.shipping-methods.by.ID] */
    /**
     * Check if ShippingMethod exists by ID
     *
     * Checks if a ShippingMethod exists with the provided `id`. Returns a `200 OK` status if the ShippingMethod exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->headByID($identifier);
    }

    /** POST /{projectKey}/shipping-methods/{ID} [operationId: post.by.projectKey.shipping-methods.by.ID] */
    /**
     * Update ShippingMethod by ID
     *
     * Updates a ShippingMethod in the Project using one or more [update actions](/api/projects/shippingMethods#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\ByID $identifier, \CommercetoolsSDK\DTOs\ShippingMethod\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\ByID\Post $query = null): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->postByID($identifier, $body, $query);
    }
}
