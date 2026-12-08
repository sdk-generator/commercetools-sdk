<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me\Password;

final class Reset extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/me/password/reset [operationId: post.by.projectKey.me.password.reset] */
    /**
     * Reset password of My Customer
     *
     * This is the last step in the [password reset process of a Customer](/api/projects/customers#password-reset-of-customer).
     *
     * Resetting a password of the Customer produces the [CustomerPasswordUpdated](ctp:api:type:CustomerPasswordUpdatedMessage) Message with `reset=true`.
     *
     * After the password is reset, all password tokens issued previously through the [password reset flow](/api/projects/customers#password-reset-of-customer) are invalidated. In addition, any access and refresh tokens issued previously through the [password flow](/api/authorization#password-flow) and [refresh token flow](/api/authorization#refresh-token-flow) are invalidated. This invalidation of tokens is [eventually consistent](/api/general-concepts#eventual-consistency).
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\CustomerResetPassword $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Password\Reset::class)->post($projectKey, $body);
    }
}
