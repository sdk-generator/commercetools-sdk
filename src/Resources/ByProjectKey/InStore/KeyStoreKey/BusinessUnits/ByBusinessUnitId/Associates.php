<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByBusinessUnitId;

final class Associates extends \CommercetoolsSDK\Client
{
    private const array GET_BY_ASSOCIATE_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/business-units/{businessUnitId}/associates/{associateId}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_business_units:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\BusinessUnit\\Associate\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get Associate in BusinessUnit in Store by ID
     *
     * Retrieves roles and permissions of an Associate in a Business Unit in a Store.
     */
    public function getByAssociateId(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByBusinessUnitId\Associates\ByAssociateId $identifier): \CommercetoolsSDK\DTOs\BusinessUnit\Associate\Response
    {
        /** @var \CommercetoolsSDK\DTOs\BusinessUnit\Associate\Response $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ASSOCIATE_ID), path: $identifier);
        return $result;
    }
}
