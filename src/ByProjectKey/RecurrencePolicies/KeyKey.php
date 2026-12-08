<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\RecurrencePolicies;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/recurrence-policies/key={key} [operationId: delete.by.projectKey.recurrence-policies.key={key}] */
    /**
     * Delete RecurrencePolicy by Key
     *
     * Deletes a Recurrence Policy in the Project.
     *
     * A Recurrence Policy can be deleted only if it is not referenced by any Embedded Price, Standalone Price, or (Custom) Line Item, otherwise a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurrencePolicies\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/recurrence-policies/key={key} [operationId: get.by.projectKey.recurrence-policies.key={key}] */
    /**
     * Get RecurrencePolicy by Key
     *
     * Retrieves a Recurrence Policy with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurrencePolicies\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/recurrence-policies/key={key} [operationId: head.by.projectKey.recurrence-policies.key={key}] */
    /**
     * Check if RecurrencePolicy exists by Key
     *
     * Checks if a Recurrence Policy exists with the provided `key`. Returns a `200` status if the Recurrence Policy exists, or a [NotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/recurrence-policies/key={key} [operationId: post.by.projectKey.recurrence-policies.key={key}] */
    /**
     * Update RecurrencePolicy by Key
     *
     * Updates a Recurrence Policy using one or more [update actions](/api/projects/recurrence-policies#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\KeyKey $identifier, \CommercetoolsSDK\DTOs\RecurrencePolicy\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurrencePolicies\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies\KeyKey::class)->post($identifier, $body, $query);
    }
}
