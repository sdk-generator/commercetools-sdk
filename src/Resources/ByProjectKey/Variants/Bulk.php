<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Variants;

final class Bulk extends \CommercetoolsSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/variants/bulk',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                ],
            ],
        ],
        'success' => [
            207,
        ],
        'errors' => [
            400 => null,
        ],
        'errorResponses' => [
            400 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Variant\\BulkUpdate\\Response',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Variant\\BulkUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Bulk Update Variants
     *
     * Applies update actions to multiple Variants in a single request.
     * Returns a `207 Multi-Status` response with the result for each Variant.
     * Each Variant is updated independently, so some may succeed while others fail.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\Variant\BulkUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Variants\Bulk\Post $query = null): \CommercetoolsSDK\DTOs\Variant\BulkUpdate\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Variant\BulkUpdate\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body, query: $query);
        return $result;
    }
}
