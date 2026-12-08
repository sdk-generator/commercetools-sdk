<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Subscriptions\ByID;

final class Health extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/subscriptions/{ID}/health',
        'security' => [
            [
                'oauth_2_0' => [],
            ],
        ],
        'errors' => [
            400 => null,
            503 => null,
        ],
        'errorResponses' => [
            400 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            503 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Get Health Status of Subscription by ID
     *
     * This endpoint can be polled by a monitoring or alerting system that checks the health of your Subscriptions. To ease integration with such systems this endpoint does not require [Authorization](/api/authorization).
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\ByID\Health $identifier): void
    {
        $this->executeInputs(self::operation(self::GET), path: $identifier);
        return;
    }
}
