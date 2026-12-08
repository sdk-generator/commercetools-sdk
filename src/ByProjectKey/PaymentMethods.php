<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class PaymentMethods extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/payment-methods [operationId: get.by.projectKey.payment-methods] */
    /**
     * Query PaymentMethods
     *
     * Retrieves all PaymentMethods in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\PaymentMethods\Get $query = null): \CommercetoolsSDK\DTOs\Payment\MethodPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/payment-methods [operationId: head.by.projectKey.payment-methods] */
    /**
     * Check if PaymentMethod exists by Query Predicate
     *
     * Checks if one or more PaymentMethods exist for the provided query predicate.
     * Returns a `200` status if any PaymentMethods match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\PaymentMethods\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/payment-methods [operationId: post.by.projectKey.payment-methods] */
    /**
     * Create PaymentMethod
     *
     * Creates a PaymentMethod in the Project.
     * This request generates the [PaymentMethodCreated](ctp:api:type:PaymentMethodCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Payment\MethodDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\PaymentMethods\Post $query = null): \CommercetoolsSDK\DTOs\Payment\Method
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/payment-methods/{ID} [operationId: delete.by.projectKey.payment-methods.by.ID] */
    /**
     * Delete PaymentMethod by ID
     *
     * Deletes a PaymentMethod in the Project.
     * This request generates the [PaymentMethodDeleted](ctp:api:type:PaymentMethodDeletedMessage) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\PaymentMethods\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Payment\Method
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/payment-methods/{ID} [operationId: get.by.projectKey.payment-methods.by.ID] */
    /**
     * Get PaymentMethod by ID
     *
     * Retrieves a PaymentMethod with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\PaymentMethods\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Payment\Method
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/payment-methods/{ID} [operationId: head.by.projectKey.payment-methods.by.ID] */
    /**
     * Check if PaymentMethod exists by ID
     *
     * Checks if a PaymentMethod exists with the provided `id`.
     * Returns a `200` status if the PaymentMethod exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods::class)->headByID($identifier);
    }

    /** POST /{projectKey}/payment-methods/{ID} [operationId: post.by.projectKey.payment-methods.by.ID] */
    /**
     * Update PaymentMethod by ID
     *
     * Updates a PaymentMethod in the Project using one or more [update actions](/api/projects/payment-methods#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\ByID $identifier, \CommercetoolsSDK\DTOs\Payment\MethodUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\PaymentMethods\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Payment\Method
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods::class)->postByID($identifier, $body, $query);
    }
}
