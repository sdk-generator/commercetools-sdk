<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Me;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomerSignInResult, ErrorResponse, MyCustomerDraft};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SignupApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        string $projectKey,
        MyCustomerDraft $body,
        string $scopeId,
        ?Connector $connector = null,
    ): CustomerSignInResult {
        /** @var CustomerSignInResult $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/signup',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_profile:' . $projectKey,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [201 => CustomerSignInResult::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
