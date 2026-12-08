<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Inventory;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/inventory/key={key} [operationId: delete.by.projectKey.inventory.key={key}] */
    /**
     * Delete InventoryEntry by Key
     *
     * Produces the [InventoryEntryDeleted](ctp:api:type:InventoryEntryDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Inventory\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/inventory/key={key} [operationId: get.by.projectKey.inventory.key={key}] */
    /**
     * Get InventoryEntry by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Inventory\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/inventory/key={key} [operationId: head.by.projectKey.inventory.key={key}] */
    /**
     * Check if InventoryEntry exists by Key
     *
     * Checks if an InventoryEntry exists with the provided `key`. Returns a `200` status if the InventoryEntry exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/inventory/key={key} [operationId: post.by.projectKey.inventory.key={key}] */
    /**
     * Update InventoryEntry by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\KeyKey $identifier, \CommercetoolsSDK\DTOs\InventoryEntry\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Inventory\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory\KeyKey::class)->post($identifier, $body, $query);
    }
}
