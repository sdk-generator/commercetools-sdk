<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Login extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/login [operationId: post.by.projectKey.login] */
    /**
     * Authenticate (sign in) Customer
     *
     * Authenticates a global Customer.
     *
     * Allows [merging](/api/customers-apis-overview#cart-merge-during-sign-in-and-sign-up) items from an anonymous Cart into the most recently modified active Cart of a Customer.
     * If no active Cart exists, the anonymous Cart becomes the Customer's active Cart.
     * If the Customer has multiple active Carts, the anonymous Cart is merged into the most recently modified active Cart.
     *
     * The anonymous Cart is not merged in any of the following cases:
     *
     *   - The referenced Shipping Method is not active.
     *   - The referenced Shipping Method is scoped to a Store that differs from the Cart's Store.
     *   - The referenced Shipping Method is scoped to a Store, but the Cart does not belong to a Store.
     *
     * If an account with the given credentials is not found, an [InvalidCredentials](ctp:api:type:InvalidCredentialsError) error is returned.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Customer\Signin $body): \CommercetoolsSDK\DTOs\Customer\SignInResult
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Login::class)->post($projectKey, $body);
    }
}
