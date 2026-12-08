<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me\Email;

final class Confirm extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/me/email/confirm [operationId: post.by.projectKey.me.email.confirm] */
    /**
     * Verify email of My Customer
     *
     * This is the last step in the [email verification process of a Customer](/api/projects/customers#email-verification-of-customer).
     *
     * After the email is verified, all email tokens issued previously through the [email verification flow](/api/projects/customers#email-verification-of-customer) are invalidated. This invalidation of tokens is [eventually consistent](/api/general-concepts#eventual-consistency).
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\CustomerEmailVerify $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Email\Confirm::class)->post($projectKey, $body);
    }
}
