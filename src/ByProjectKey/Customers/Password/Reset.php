<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers\Password;

final class Reset extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/customers/password/reset [operationId: post.by.projectKey.customers.password.reset] */
    /**
     * Reset password of Customer
     *
     * Use this method to reset a global Customer's password during their [password reset process](/api/customers-apis-overview#customer-password-reset).
     *
     * Resetting the password of the Customer produces the [CustomerPasswordUpdated](ctp:api:type:CustomerPasswordUpdatedMessage) Message with `reset=true`.
     *
     * After the password is reset, all password tokens issued previously through the [password reset flow](/api/projects/customers#password-reset-of-customer) are invalidated. In addition, any access and refresh tokens issued previously through the [password flow](/api/authorization#password-flow) and [refresh token flow](/api/authorization#refresh-token-flow) are invalidated. This invalidation of tokens is [eventually consistent](/api/general-concepts#eventual-consistency).
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Customer\ResetPassword $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\Password\Reset::class)->post($projectKey, $body);
    }
}
