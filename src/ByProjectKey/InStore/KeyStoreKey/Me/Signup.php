<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Me;

final class Signup extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/in-store/key={storeKey}/me/signup [operationId: post.by.projectKey.in-store.key={storeKey}.me.signup] */
    /**
     * Create (sign up) My Customer in Store
     *
     * If used with an optional [access token for an anonymous session](ctp:api:type:AnonymousSession), all Orders and Carts that belong to the `anonymousId` are assigned to the newly created Customer.
     *
     * If omitted in the request body, the [Customer](ctp:api:type:Customer) `stores` field is set to the [Store](ctp:api:type:Store) specified in the path parameter.
     *
     * If the Customer has multiple active Carts, the anonymous Cart is [merged](/api/customers-apis-overview#cart-merge-during-sign-in-and-sign-up) into the most recently modified active Cart.
     *
     * Creating a Customer produces the [CustomerCreated](ctp:api:type:CustomerCreatedMessage) Message.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\Signup $identifier, \CommercetoolsSDK\DTOs\My\CustomerDraft $body): \CommercetoolsSDK\DTOs\Customer\SignInResult
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\Signup::class)->post($identifier, $body);
    }
}
