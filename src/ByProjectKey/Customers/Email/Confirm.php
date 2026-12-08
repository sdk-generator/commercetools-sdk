<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers\Email;

final class Confirm extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/customers/email/confirm [operationId: post.by.projectKey.customers.email.confirm] */
    /**
     * Verify email of Customer
     *
     * Use this method to verify a global Customer's email during their [email verification process](/api/customers-apis-overview#customer-email-verification).
     *
     * Verifying the email of the Customer produces the [CustomerEmailVerified](ctp:api:type:CustomerEmailVerifiedMessage) Message.
     *
     * After the email is verified, all email tokens issued previously through the [email verification flow](/api/projects/customers#email-verification-of-customer) are invalidated. This invalidation of tokens is [eventually consistent](/api/general-concepts#eventual-consistency).
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Customer\EmailVerify $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\Email\Confirm::class)->post($projectKey, $body);
    }
}
