<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Customers;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomerCreatePasswordResetToken, CustomerToken, ErrorResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PasswordTokenApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        string $projectKey,
        CustomerCreatePasswordResetToken $body,
        ?Connector $connector = null,
    ): CustomerToken {
        /** @var CustomerToken $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/customers/password-token',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_customers:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomerToken::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
