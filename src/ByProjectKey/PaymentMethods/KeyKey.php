<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\PaymentMethods;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/payment-methods/key={key} [operationId: delete.by.projectKey.payment-methods.key={key}] */
    /**
     * Delete PaymentMethod by Key
     *
     * Deletes a PaymentMethod in the Project.
     * This request generates the [PaymentMethodDeleted](ctp:api:type:PaymentMethodDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\PaymentMethods\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Payment\Method
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/payment-methods/key={key} [operationId: get.by.projectKey.payment-methods.key={key}] */
    /**
     * Get PaymentMethod by Key
     *
     * Retrieves a PaymentMethod with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\PaymentMethods\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Payment\Method
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/payment-methods/key={key} [operationId: head.by.projectKey.payment-methods.key={key}] */
    /**
     * Check if PaymentMethod exists by Key
     *
     * Checks if a PaymentMethod exists with the provided `key`.
     * Returns a `200` status if the PaymentMethod exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/payment-methods/key={key} [operationId: post.by.projectKey.payment-methods.key={key}] */
    /**
     * Update PaymentMethod by Key
     *
     * Updates a PaymentMethod in the Project using one or more [update actions](/api/projects/payment-methods#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\KeyKey $identifier, \CommercetoolsSDK\DTOs\Payment\MethodUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\PaymentMethods\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Payment\Method
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods\KeyKey::class)->post($identifier, $body, $query);
    }
}
