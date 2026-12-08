<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class Login extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/in-store/key={storeKey}/login [operationId: post.by.projectKey.in-store.key={storeKey}.login] */
    /**
     * Authenticate (sign in) Customer in Store
     *
     * Authenticates a Customer associated with a [Store](ctp:api:type:Store).
     *
     * Allows [merging](/api/customers-apis-overview#cart-merge-during-sign-in-and-sign-up) items from an anonymous Cart into the most recently modified active Cart of a Customer.
     * If no active Cart exists, the anonymous Cart becomes the Customer's active Cart.
     * If the Customer has multiple active Carts, the anonymous Cart is merged into the most recently modified active Cart.
     *
     * The anonymous Cart is not merged in any of the following cases:
     *
     * - The referenced Shipping Method is not active.
     * - The referenced Shipping Method is scoped to a Store that differs from the Cart's Store.
     * - The referenced Shipping Method is scoped to a Store, but the Cart does not belong to a Store.
     *
     * If the Customer exists in the Project but the `stores` field references a different [Store](ctp:api:type:Store), this method returns an [InvalidCredentials](ctp:api:type:InvalidCredentialsError) error.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Login $identifier, \CommercetoolsSDK\DTOs\Customer\Signin $body): \CommercetoolsSDK\DTOs\Customer\SignInResult
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Login::class)->post($identifier, $body);
    }
}
