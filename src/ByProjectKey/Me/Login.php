<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class Login extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/me/login [operationId: post.by.projectKey.me.login] */
    /**
     * Authenticate (sign in) My Customer
     *
     * Retrieves the authenticated customer (that matches the given email/password pair).
     *
     * If used with an optional [access token for an anonymous session](ctp:api:type:AnonymousSession), all Orders and Carts that belong to the `anonymousId` are assigned to the newly logged-in Customer.
     *
     * - If the Customer does not have a Cart yet, the most recently modified anonymous cart becomes the Customer's Cart.
     * - If the Customer already has a Cart, the most recently modified anonymous cart is handled in accordance with [AnonymousCartSignInMode](ctp:api:type:AnonymousCartSignInMode).
     *
     * If an account with the given credentials is not found, an [InvalidCredentials](ctp:api:type:InvalidCredentialsError) error is returned.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\CustomerSignin $body): \CommercetoolsSDK\DTOs\Customer\SignInResult
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Login::class)->post($projectKey, $body);
    }
}
