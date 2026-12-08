<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Types;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/types/key={key} [operationId: delete.by.projectKey.types.key={key}] */
    /**
     * Delete Type by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Types\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Types\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/types/key={key} [operationId: get.by.projectKey.types.key={key}] */
    /**
     * Get Type by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Types\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Types\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/types/key={key} [operationId: head.by.projectKey.types.key={key}] */
    /**
     * Check if Type exists by Key
     *
     * Checks if a Type exists with the provided `key`. Returns a `200` status if the Type exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Types\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/types/key={key} [operationId: post.by.projectKey.types.key={key}] */
    /**
     * Update Type by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Types\KeyKey $identifier, \CommercetoolsSDK\DTOs\Type\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Types\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types\KeyKey::class)->post($identifier, $body, $query);
    }
}
