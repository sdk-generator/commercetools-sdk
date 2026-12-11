<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits\ByID;

final class Apply extends \CommercetoolsSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/orders/edits/{ID}/apply',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_order_edits:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Order\\Edit',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Order\\EditApply',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Apply order edit
     *
     * Applying an OrderEdit produces the [OrderEditApplied](ctp:api:type:OrderEditAppliedMessage) Message.
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\ByID\Apply $identifier, \CommercetoolsSDK\DTOs\Order\EditApply $body): \CommercetoolsSDK\DTOs\Order\Edit
    {
        /** @var \CommercetoolsSDK\DTOs\Order\Edit $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body);
        return $result;
    }
}
