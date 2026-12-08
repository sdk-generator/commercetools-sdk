<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers;

final class EmailTokenEmailToken extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/customers/email-token={emailToken} [operationId: get.by.projectKey.customers.email-token={emailToken}] */
    /**
     * Get Customer by email token
     *
     * Use this method to retrieve a global Customer's details by using the email token during their [email verification process](/api/customers-apis-overview#customer-email-verification).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\EmailTokenEmailToken $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Customers\EmailTokenEmailToken\Get $query = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\EmailTokenEmailToken::class)->get($identifier, $query);
    }
}
