<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\CustomObjects;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomObject, ErrorResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\CustomObjects\ByContainer\ByKey\Delete\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\CustomObjects\ByContainer\ByKey\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Path\ByProjectKey\CustomObjects\ByContainer\ByKey;
use \CommercetoolsSDK\Query\ByProjectKey\CustomObjects\ByContainer\ByKey\{Delete, Get};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByContainerApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function deleteByProjectKeyAndContainerAndKey(
        ByKey $path,
        ?Delete $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObject {
        /** @var CustomObject $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/custom-objects/{container}/{key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                        'manage_orders:' . $path->projectKey,
                        'manage_customers:' . $path->projectKey,
                        'manage_key_value_documents:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomObject::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 409 => ErrorResponse::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndContainerAndKey(
        ByKey $path,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObject {
        /** @var CustomObject $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/custom-objects/{container}/{key}',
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
            responses: [200 => CustomObject::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
