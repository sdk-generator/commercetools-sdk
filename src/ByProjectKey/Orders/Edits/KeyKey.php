<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Orders\Edits;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/orders/edits/key={key} [operationId: delete.by.projectKey.orders.edits.key={key}] */
    /**
     * Delete OrderEdit by Key
     *
     * Deletes an OrderEdit in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\Edits\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Order\Edit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/orders/edits/key={key} [operationId: get.by.projectKey.orders.edits.key={key}] */
    /**
     * Get OrderEdit by Key
     *
     * Retrieves an OrderEdit with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\Edits\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Order\Edit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/orders/edits/key={key} [operationId: head.by.projectKey.orders.edits.key={key}] */
    /**
     * Check if OrderEdit exists by Key
     *
     * Checks if an OrderEdit exists with the provided `key`. Returns a `200` status if the OrderEdit exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/orders/edits/key={key} [operationId: post.by.projectKey.orders.edits.key={key}] */
    /**
     * Update OrderEdit by Key
     *
     * Updates an OrderEdit in the Project using one or more [update actions](/api/projects/order-edits#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\KeyKey $identifier, \CommercetoolsSDK\DTOs\Order\EditUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\Edits\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Order\Edit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits\KeyKey::class)->post($identifier, $body, $query);
    }
}
