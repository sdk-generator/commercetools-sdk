<?php
declare(strict_types=1);

namespace CommercetoolsSDK;

use \InvalidArgumentException;
use \LogicException;
use \SDKRuntime\{ApiClient, Connector};

abstract class CommercetoolsSDK
{
    use ApiClient;

    public const array SERVERS = [
        [
            'url' => 'https://api.{region}.commercetools.com',
            'variables' => [
                'region' => [
                    'default' => 'us-central1.gcp',
                    'enum' => [
                        'us-central1.gcp',
                        'us-east-2.aws',
                        'europe-west1.gcp',
                        'eu-central-1.aws',
                        'australia-southeast1.gcp',
                    ],
                ],
            ],
        ],
    ];

    final protected static function connection(?Connector $connector, string|int|null $server = null): Connector
    {
        $connector ??= static::$connector ?? throw new LogicException('Connect the SDK first.');
        if ($server !== null) {
            $connector = $connector->server($server);
        }
        if (!$connector->http_errors) {
            throw new InvalidArgumentException('Use http_errors: true to receive typed HTTP errors.');
        }
        return $connector;
    }
}
