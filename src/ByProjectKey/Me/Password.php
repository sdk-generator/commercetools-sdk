<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class Password extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/me/password [operationId: post.by.projectKey.me.password] */
    /**
     * Change password of My Customer
     *
     * Changing the password of the Customer produces the [CustomerPasswordUpdated](ctp:api:type:CustomerPasswordUpdatedMessage) Message with `reset=false`.
     *
     * If the current password does not match, an [InvalidCurrentPassword](ctp:api:type:InvalidCurrentPasswordError) error is returned.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\CustomerChangePassword $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Password::class)->post($projectKey, $body);
    }
}
