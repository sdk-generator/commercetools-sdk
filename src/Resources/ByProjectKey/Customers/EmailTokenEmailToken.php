<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Customers;

final class EmailTokenEmailToken extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/customers/email-token={emailToken}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_customers:{projectKey}',
                ],
            ],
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get Customer by email token
     *
     * Use this method to retrieve a global Customer's details by using the email token during their [email verification process](/api/customers-apis-overview#customer-email-verification).
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\EmailTokenEmailToken $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Customers\EmailTokenEmailToken\Get $query = null): \CommercetoolsSDK\DTOs\Customer
    {
        /** @var \CommercetoolsSDK\DTOs\Customer $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }
}
