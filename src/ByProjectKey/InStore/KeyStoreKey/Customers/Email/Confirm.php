<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Customers\Email;

final class Confirm extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/in-store/key={storeKey}/customers/email/confirm [operationId: post.by.projectKey.in-store.key={storeKey}.customers.email.confirm] */
    /**
     * Verify email of Customer in Store
     *
     * Use this method to verify a Store-specific Customer's email during their [email verification process](/api/customers-apis-overview#customer-email-verification).
     *
     * Verifying the email of the Customer produces the [CustomerEmailVerified](ctp:api:type:CustomerEmailVerifiedMessage) Message.
     *
     * If the Customer exists in the Project but the `stores` field references a different [Store](ctp:api:type:Store), this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * After the email is verified, all email tokens issued previously through the [email verification flow](/api/projects/customers#email-verification-of-customer) are invalidated. This invalidation of tokens is [eventually consistent](/api/general-concepts#eventual-consistency).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\Email\Confirm $identifier, \CommercetoolsSDK\DTOs\Customer\EmailVerify $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\Email\Confirm::class)->post($identifier, $body);
    }
}
