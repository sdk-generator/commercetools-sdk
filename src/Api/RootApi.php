<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Project, ProjectUpdate};
use \CommercetoolsSDK\Headers\GetByProjectKeyResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RootApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Project {
        /** @var Project $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}',
            path: new UriParams(['projectKey' => $projectKey]),
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_project_settings:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => Project::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}',
            path: new UriParams(['projectKey' => $projectKey]),
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_project_settings:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null],
            connector: self::connection($connector),
        );
    }

    public static function postByProjectKey(
        string $projectKey,
        ProjectUpdate $body,
        ?Connector $connector = null,
    ): Project {
        /** @var Project $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_project_settings:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => Project::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
