<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey\Me;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Customer, ErrorResponse, MyCustomerChangePassword};
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Me\Password;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PasswordApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        Password $path,
        MyCustomerChangePassword $body,
        string $scopeId,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/me/password',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_profile:' . $path->projectKey,
                        'manage_my_profile:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => Customer::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 409 => ErrorResponse::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
