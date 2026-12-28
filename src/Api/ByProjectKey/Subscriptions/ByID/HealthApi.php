<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Subscriptions\ByID;

use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\Path\ByProjectKey\Subscriptions\ByID\Health;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class HealthApi extends CommercetoolsSDK
{
    public static function getByProjectKeyAndID(
        Health $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::GET,
            uri: '/{projectKey}/subscriptions/{ID}/health',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [],
                ],
            ],
            responses: [200 => null, 400 => null, 503 => null],
            connector: self::connection($connector),
        );
    }
}
