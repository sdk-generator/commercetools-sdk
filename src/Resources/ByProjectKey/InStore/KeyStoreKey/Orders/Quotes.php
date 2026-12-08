<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders;

final class Quotes extends \CommercetoolsSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/orders/quotes',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_quotes:{projectKey}',
                    'manage_quotes:{projectKey}:{storeKey}',
                ],
            ],
        ],
        'success' => [
            201,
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Order',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Order\\FromQuoteDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create Order in Store from Quote
     *
     * Creates an Order from a [Quote](ctp:api:type:Quote) in a [Store](ctp:api:type:Store). The referenced Quote must have the `Pending` [state](ctp:api:type:QuoteState) and must be valid (not past the `validTo` date); otherwise, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * Produces the [OrderCreated](ctp:api:type:OrderCreatedMessage) Message.
     *
     * Specific Error Codes:
     *
     * - [OutOfStock](ctp:api:type:OutOfStockError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [InvalidOperation](ctp:api:type:InvalidOperationError)
     * - [CountryNotConfiguredInStore](ctp:api:type:CountryNotConfiguredInStoreError)
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders\Quotes $identifier, \CommercetoolsSDK\DTOs\Order\FromQuoteDraft $body): \CommercetoolsSDK\DTOs\Order
    {
        /** @var \CommercetoolsSDK\DTOs\Order $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body);
        return $result;
    }
}
