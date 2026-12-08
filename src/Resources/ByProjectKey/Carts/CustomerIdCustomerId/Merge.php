<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Carts\CustomerIdCustomerId;

final class Merge extends \CommercetoolsSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/carts/customer-id={customerId}/merge',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_orders:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Cart',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\MergeCartDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Merge Cart
     *
     * Merges items from an anonymous Cart into the most recently modified active Cart of a Customer. If no active Cart exists, the anonymous Cart becomes the Customer's active Cart.
     * For more information about merge mode behaviors, merge rules, and tax recalculation, see [Merge a Cart](/api/carts-orders-apis-overview#merge-a-cart).
     *
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Cart's Store.
     *     - The referenced Shipping Method is scoped to a Store, but the Cart does not belong to a Store.
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\CustomerIdCustomerId\Merge $identifier, \CommercetoolsSDK\DTOs\MergeCartDraft $body): \CommercetoolsSDK\DTOs\Cart
    {
        /** @var \CommercetoolsSDK\DTOs\Cart $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body);
        return $result;
    }
}
