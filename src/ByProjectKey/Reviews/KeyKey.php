<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Reviews;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/reviews/key={key} [operationId: delete.by.projectKey.reviews.key={key}] */
    /**
     * Delete Review by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Reviews\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Reviews\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Review
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/reviews/key={key} [operationId: get.by.projectKey.reviews.key={key}] */
    /**
     * Get Review by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Reviews\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Reviews\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Review
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/reviews/key={key} [operationId: head.by.projectKey.reviews.key={key}] */
    /**
     * Check if Review exists by Key
     *
     * Checks if a Review exists with the provided `key`. Returns a `200` status if the Review exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Reviews\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/reviews/key={key} [operationId: post.by.projectKey.reviews.key={key}] */
    /**
     * Update Review by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Reviews\KeyKey $identifier, \CommercetoolsSDK\DTOs\Review\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Reviews\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Review
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews\KeyKey::class)->post($identifier, $body, $query);
    }
}
