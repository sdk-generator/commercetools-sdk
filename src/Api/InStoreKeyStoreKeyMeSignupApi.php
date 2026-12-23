<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomerSignInResult, ErrorResponse, MyCustomerDraft};
use \CommercetoolsSDK\Path\ProjectKeyStoreKeyPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyMeSignupApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        ProjectKeyStoreKeyPath $path,
        MyCustomerDraft $body,
        string $scopeId,
        ?Connector $connector = null,
    ): CustomerSignInResult {
        /** @var CustomerSignInResult $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/me/signup',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_profile:' . $path->projectKey,
                        'manage_my_profile:' . $path->projectKey . ':' . $path->storeKey,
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
