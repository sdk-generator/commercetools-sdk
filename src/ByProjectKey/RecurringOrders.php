<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class RecurringOrders extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/recurring-orders [operationId: get.by.projectKey.recurring-orders] */
    /**
     * Query RecurringOrders
     *
     * Retrieves Recurring Orders in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurringOrders\Get $query = null): \CommercetoolsSDK\DTOs\RecurringOrder\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/recurring-orders [operationId: head.by.projectKey.recurring-orders] */
    /**
     * Check if RecurringOrder exists by Query Predicate
     *
     * Checks if one or more Recurring Orders exist for the provided query predicate. Returns a `200` status if any Recurring Orders match the query predicate, or a [NotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurringOrders\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/recurring-orders [operationId: post.by.projectKey.recurring-orders] */
    /**
     * Create RecurringOrder
     *
     * Creates a Recurring Order in the Project.
     * Produces the [RecurringOrderCreated](ctp:api:type:RecurringOrderCreatedMessage) message.
     *
     * The Cart is validated to ensure that it is convertible to an [Order](ctp:api:type:Order). If the validation fails, an error is returned.
     * If the expiration date has been reached when the [Recurring Order](ctp:api:type:RecurringOrder) is processed, its [RecurringOrderState](ctp:api:type:RecurringOrderState) will be updated to `Expired`, and no Order will be created.
     *
     * If a server-side problem occurs, indicated by a 500 Internal Server Error HTTP response, the Recurring Order creation may still successfully complete after the error is returned.
     * If you receive this error, you should verify the status of the Recurring Order by querying a unique identifier supplied during the creation request, such as the key.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\RecurringOrder\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurringOrders\Post $query = null): \CommercetoolsSDK\DTOs\RecurringOrder
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/recurring-orders/{ID} [operationId: delete.by.projectKey.recurring-orders.by.ID] */
    /**
     * Delete RecurringOrder by ID
     *
     * Deletes a Recurring Order in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\RecurringOrders\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurringOrders\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\RecurringOrder
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/recurring-orders/{ID} [operationId: get.by.projectKey.recurring-orders.by.ID] */
    /**
     * Get RecurringOrder by ID
     *
     * Retrieves a Recurring Order with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\RecurringOrders\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurringOrders\ByID\Get $query = null): \CommercetoolsSDK\DTOs\RecurringOrder
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/recurring-orders/{ID} [operationId: head.by.projectKey.recurring-orders.by.ID] */
    /**
     * Check if RecurringOrder exists by ID
     *
     * Checks if a Recurring Order exists with the provided `id`. Returns a `200` status if the Recurring Order exists, or a [NotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\RecurringOrders\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders::class)->headByID($identifier);
    }

    /** POST /{projectKey}/recurring-orders/{ID} [operationId: post.by.projectKey.recurring-orders.by.ID] */
    /**
     * Update RecurringOrder by ID
     *
     * Updates a Recurring Order using one or more [update actions](/api/projects/recurring-orders#update-actions).
     *
     * A Recurring Order can only be updated when it is not processing an Order. Otherwise, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\RecurringOrders\ByID $identifier, \CommercetoolsSDK\DTOs\RecurringOrder\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurringOrders\ByID\Post $query = null): \CommercetoolsSDK\DTOs\RecurringOrder
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders::class)->postByID($identifier, $body, $query);
    }
}
