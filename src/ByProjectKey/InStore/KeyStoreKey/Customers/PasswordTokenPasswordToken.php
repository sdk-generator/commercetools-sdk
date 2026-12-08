<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Customers;

final class PasswordTokenPasswordToken extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/customers/password-token={passwordToken} [operationId: get.by.projectKey.in-store.key={storeKey}.customers.password-token={passwordToken}] */
    /**
     * Get Customer in Store by password token
     *
     * Use this method to retrieve a Store-specific Customer's details by using the password reset token during their [password reset process](/api/customers-apis-overview#customer-password-reset).
     *
     * If the Customer exists in the Project but the `stores` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\PasswordTokenPasswordToken $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Customers\PasswordTokenPasswordToken\Get $query = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\PasswordTokenPasswordToken::class)->get($identifier, $query);
    }
}
