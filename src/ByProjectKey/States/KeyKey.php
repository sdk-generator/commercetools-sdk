<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\States;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/states/key={key} [operationId: delete.by.projectKey.states.key={key}] */
    /**
     * Delete State by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\States\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/states/key={key} [operationId: get.by.projectKey.states.key={key}] */
    /**
     * Get State by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\States\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/states/key={key} [operationId: head.by.projectKey.states.key={key}] */
    /**
     * Check if State exists by Key
     *
     * Checks if a State exists with the provided `key`. Returns a `200` status if the State exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\States\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/states/key={key} [operationId: post.by.projectKey.states.key={key}] */
    /**
     * Update State by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\States\KeyKey $identifier, \CommercetoolsSDK\DTOs\State\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States\KeyKey::class)->post($identifier, $body, $query);
    }
}
