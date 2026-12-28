<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Extensions;

use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ExtensionDraft};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ValidateApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        string $projectKey,
        ExtensionDraft $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/{projectKey}/extensions/validate',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_extensions:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        );
    }
}
