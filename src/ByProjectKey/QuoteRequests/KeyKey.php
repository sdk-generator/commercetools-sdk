<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\QuoteRequests;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/quote-requests/key={key} [operationId: delete.by.projectKey.quote-requests.key={key}] */
    /**
     * Delete QuoteRequest by Key
     *
     * Deletes a QuoteRequest in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\QuoteRequests\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\QuoteRequests\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/quote-requests/key={key} [operationId: get.by.projectKey.quote-requests.key={key}] */
    /**
     * Get QuoteRequest by Key
     *
     * Retrieves a QuoteRequest with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\QuoteRequests\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\QuoteRequests\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/quote-requests/key={key} [operationId: head.by.projectKey.quote-requests.key={key}] */
    /**
     * Check if QuoteRequest exists by Key
     *
     * Checks if a QuoteRequest exists with the provided `key`. Returns a `200 OK` status if the QuoteRequest exists, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\QuoteRequests\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/quote-requests/key={key} [operationId: post.by.projectKey.quote-requests.key={key}] */
    /**
     * Update QuoteRequest by Key
     *
     * Updates a QuoteRequest in the Project using one or more [update actions](/api/projects/quote-requests#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\QuoteRequests\KeyKey $identifier, \CommercetoolsSDK\DTOs\Quote\RequestUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\QuoteRequests\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests\KeyKey::class)->post($identifier, $body, $query);
    }
}
