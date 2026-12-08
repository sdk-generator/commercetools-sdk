<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Payments extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/payments [operationId: get.by.projectKey.payments] */
    /**
     * Query Payments
     *
     * Retrieves Payments in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Payments\Get $query = null): \CommercetoolsSDK\DTOs\Payment\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/payments [operationId: head.by.projectKey.payments] */
    /**
     * Check if Payment exists by Query Predicate
     *
     * Checks if one or more Payments exist for the provided query predicate. Returns a `200` status if any Payments match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Payments\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/payments [operationId: post.by.projectKey.payments] */
    /**
     * Create Payment
     *
     * Creates a Payment in the Project.
     * Creating a Payment produces the [PaymentCreated](ctp:api:type:PaymentCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Payment\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Payments\Post $query = null): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/payments/{ID} [operationId: delete.by.projectKey.payments.by.ID] */
    /**
     * Delete Payment by ID
     *
     * Deletes a Payment in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Payments\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/payments/{ID} [operationId: get.by.projectKey.payments.by.ID] */
    /**
     * Get Payment by ID
     *
     * Retrieves a Payment with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Payments\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/payments/{ID} [operationId: head.by.projectKey.payments.by.ID] */
    /**
     * Check if Payment exists by ID
     *
     * Checks if a Payment exists with the provided `id`. Returns a `200` status if the Payment exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->headByID($identifier);
    }

    /** POST /{projectKey}/payments/{ID} [operationId: post.by.projectKey.payments.by.ID] */
    /**
     * Update Payment by ID
     *
     * Updates a Payment in the Project using one or more [update actions](/api/projects/payments#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\ByID $identifier, \CommercetoolsSDK\DTOs\Payment\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Payments\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->postByID($identifier, $body, $query);
    }
}
