<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers;

final class Password extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/customers/password [operationId: post.by.projectKey.customers.password] */
    /**
     * Change password of Customer
     *
     * Changing the password produces the [CustomerPasswordUpdated](ctp:api:type:CustomerPasswordUpdatedMessage) Message with `reset=false`.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Customer\ChangePassword $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\Password::class)->post($projectKey, $body);
    }
}
