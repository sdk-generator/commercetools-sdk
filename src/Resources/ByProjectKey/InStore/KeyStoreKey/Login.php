<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey;

final class Login extends \CommercetoolsSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/login',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_customers:{projectKey}',
                    'manage_customers:{projectKey}:{storeKey}',
                ],
            ],
        ],
        'errors' => [
            400 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            401 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            403 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            404 => null,
            500 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            502 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            503 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            502 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            503 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer\\SignInResult',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Customer\\Signin',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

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
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Login $identifier, \CommercetoolsSDK\DTOs\Customer\Signin $body): \CommercetoolsSDK\DTOs\Customer\SignInResult
    {
        /** @var \CommercetoolsSDK\DTOs\Customer\SignInResult $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body);
        return $result;
    }
}
