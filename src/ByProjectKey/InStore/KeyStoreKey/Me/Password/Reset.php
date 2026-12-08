<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Me\Password;

final class Reset extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/in-store/key={storeKey}/me/password/reset [operationId: post.by.projectKey.in-store.key={storeKey}.me.password.reset] */
    /**
     * Reset password of My Customer in Store
     *
     * This is the last step in the [password reset process of the authenticated Customer](/api/projects/customers#password-reset-of-customer-in-store).
     *
     * Resetting a password produces the Customer [CustomerPasswordUpdated](ctp:api:type:CustomerPasswordUpdatedMessage) Message with `reset=true`.
     *
     * After the password is reset, all password tokens issued previously through the [password reset flow](/api/projects/customers#password-reset-of-customer) are invalidated. In addition, any access and refresh tokens issued previously through the [password flow](/api/authorization#password-flow) and [refresh token flow](/api/authorization#refresh-token-flow) are invalidated. This invalidation of tokens is [eventually consistent](/api/general-concepts#eventual-consistency).
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Customer exists with the `id` specified in the [customer:{id}](/scopes#internal-oauth) scope.
     * - If the Customer exists but is associated with a different Store than what is specified in the `manage_my_profile:{projectKey}:{storeKey}` scope.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\Password\Reset $identifier, \CommercetoolsSDK\DTOs\My\CustomerResetPassword $body): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\Password\Reset::class)->post($identifier, $body);
    }
}
