<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Customers;

final class EmailToken extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/in-store/key={storeKey}/customers/email-token [operationId: post.by.projectKey.in-store.key={storeKey}.customers.email-token] */
    /**
     * Create email token for Customer in Store
     *
     * Use this method to create an email token for a Store-specific Customer during their [email verification process](/api/customers-apis-overview#customer-email-verification).
     *
     * If the Customer exists in the Project but the `stores` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * Creating an email token for the Customer produces the [CustomerEmailTokenCreated](ctp:api:type:CustomerEmailTokenCreatedMessage) Message.
     * The Message will include the token's value, if the token's validity is 60 minutes or less.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\EmailToken $identifier, \CommercetoolsSDK\DTOs\Customer\CreateEmailToken $body): \CommercetoolsSDK\DTOs\Customer\Token
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\EmailToken::class)->post($identifier, $body);
    }
}
