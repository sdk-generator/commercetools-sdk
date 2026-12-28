<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomObject, CustomObjectDraft, CustomObjectPagedQueryResponse, ErrorResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\CustomObjects\ByContainer\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\CustomObjects\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\CustomObjects\Post\Response201;
use \CommercetoolsSDK\Path\ByProjectKey\CustomObjects\ByContainer;
use \CommercetoolsSDK\Query\ByProjectKey\CustomObjects\{Get, Head, Post};
use \CommercetoolsSDK\Query\ByProjectKey\CustomObjects\ByContainer\Get as ByContainerGet;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomObjectsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObjectPagedQueryResponse {
        /** @var CustomObjectPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/custom-objects',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                        'view_orders:' . $projectKey,
                        'view_customers:' . $projectKey,
                        'view_key_value_documents:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomObjectPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?Head $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/custom-objects',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                        'view_orders:' . $projectKey,
                        'view_customers:' . $projectKey,
                        'view_key_value_documents:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        CustomObjectDraft $body,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObject {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/custom-objects',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $projectKey,
                        'manage_orders:' . $projectKey,
                        'manage_customers:' . $projectKey,
                        'manage_key_value_documents:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomObject::class, 201 => CustomObject::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndContainer(
        ByContainer $path,
        ?ByContainerGet $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObjectPagedQueryResponse {
        /** @var CustomObjectPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/custom-objects/{container}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_orders:' . $path->projectKey,
                        'view_customers:' . $path->projectKey,
                        'view_key_value_documents:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomObjectPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
