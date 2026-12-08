<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers;

final class PasswordToken extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/customers/password-token [operationId: post.by.projectKey.customers.password-token] */
    /**
     * Create password reset token for Customer
     *
     * Use this method to create a password reset token for a global Customer during their [password reset process](/api/customers-apis-overview#customer-password-reset).
     *
     * Creating a password reset token for the Customer produces the [CustomerPasswordTokenCreated](ctp:api:type:CustomerPasswordTokenCreatedMessage) Message.
     * The Message will include the token's value, if the token's validity is 60 minutes or less.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Customer\CreatePasswordResetToken $body): \CommercetoolsSDK\DTOs\Customer\Token
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\PasswordToken::class)->post($projectKey, $body);
    }
}
