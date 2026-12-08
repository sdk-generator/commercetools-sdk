<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Customers;

final class PasswordToken extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/in-store/key={storeKey}/customers/password-token [operationId: post.by.projectKey.in-store.key={storeKey}.customers.password-token] */
    /**
     * Create password reset token for Customer in Store
     *
     * Use this method to create a password reset token for a Store-specific Customer during their [password reset process](/api/customers-apis-overview#customer-password-reset).
     *
     * If the Customer exists in the Project but the `stores` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * Creating a password reset token for the Customer produces the [CustomerPasswordTokenCreated](ctp:api:type:CustomerPasswordTokenCreatedMessage) Message.
     * The Message will include the token's value, if the token's validity is 60 minutes or less.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\PasswordToken $identifier, \CommercetoolsSDK\DTOs\Customer\CreatePasswordResetToken $body): \CommercetoolsSDK\DTOs\Customer\Token
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\PasswordToken::class)->post($identifier, $body);
    }
}
