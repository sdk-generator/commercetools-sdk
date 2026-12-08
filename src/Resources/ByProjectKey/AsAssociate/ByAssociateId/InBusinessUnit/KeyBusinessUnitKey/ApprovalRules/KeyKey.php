<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_approval_rules:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Approval\\Rule',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get ApprovalRule in BusinessUnit by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Approval\Rule
    {
        /** @var \CommercetoolsSDK\DTOs\Approval\Rule $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_approval_rules:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            409 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            409 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Approval\\Rule',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Approval\\RuleUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update ApprovalRule in BusinessUnit by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey $identifier, \CommercetoolsSDK\DTOs\Approval\RuleUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Approval\Rule
    {
        /** @var \CommercetoolsSDK\DTOs\Approval\Rule $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
