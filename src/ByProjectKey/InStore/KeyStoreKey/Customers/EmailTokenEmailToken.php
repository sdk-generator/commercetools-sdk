<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Customers;

final class EmailTokenEmailToken extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/customers/email-token={emailToken} [operationId: get.by.projectKey.in-store.key={storeKey}.customers.email-token={emailToken}] */
    /**
     * Get Customer in Store by email token
     *
     * Use this method to retrieve a Store-specific Customer's details by using the email token during their [email verification process](/api/customers-apis-overview#customer-email-verification).
     *
     * If the Customer exists in the Project but the `stores` field references a different [Store](ctp:api:type:Store), this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\EmailTokenEmailToken $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Customers\EmailTokenEmailToken\Get $query = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\EmailTokenEmailToken::class)->get($identifier, $query);
    }
}
