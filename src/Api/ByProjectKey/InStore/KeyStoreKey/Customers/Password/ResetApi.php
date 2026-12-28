<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey\Customers\Password;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Customer, CustomerResetPassword, ErrorResponse};
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Customers\Password\Reset;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ResetApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        Reset $path,
        CustomerResetPassword $body,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/customers/password/reset',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_customers:' . $path->projectKey,
                        'manage_customers:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => Customer::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
