<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers;

final class EmailToken extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/customers/email-token [operationId: post.by.projectKey.customers.email-token] */
    /**
     * Create email token for Customer
     *
     * Use this method to create an email token for a global Customer during their [email verification process](/api/customers-apis-overview#customer-email-verification).
     *
     * Creating an email token for the Customer produces the [CustomerEmailTokenCreated](ctp:api:type:CustomerEmailTokenCreatedMessage) Message.
     * The Message will include the token's value, if the token's validity is 60 minutes or less.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Customer\CreateEmailToken $body): \CommercetoolsSDK\DTOs\Customer\Token
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\EmailToken::class)->post($projectKey, $body);
    }
}
