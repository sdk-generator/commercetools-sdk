<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Customers;

final class Password extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/in-store/key={storeKey}/customers/password [operationId: post.by.projectKey.in-store.key={storeKey}.customers.password] */
    /**
     * Change password of Customer in Store
     *
     * Changing the password of the Customer produces the [CustomerPasswordUpdated](ctp:api:type:CustomerPasswordUpdatedMessage) Message with `reset=false`.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\Password $identifier, \CommercetoolsSDK\DTOs\Customer\ChangePassword $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\Password::class)->post($identifier, $body);
    }
}
