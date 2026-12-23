<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Channel, ChannelDraft, ChannelPagedQueryResponse, ChannelUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyChannelsByIDResponse200Headers, GetByProjectKeyChannelsResponse200Headers,
    PostByProjectKeyChannelsByIDResponse200Headers, PostByProjectKeyChannelsResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath0763748b;
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, ExpandVersionQuery604d1d34, HeadByProjectKeyChannelsQuery,
    VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ChannelsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyChannelsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ChannelPagedQueryResponse {
        /** @var ChannelPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/channels',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_channels:' . $projectKey,
                        'view_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => ChannelPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?HeadByProjectKeyChannelsQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/channels',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_channels:' . $projectKey,
                        'view_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyChannelsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        ChannelDraft $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Channel {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/channels',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_channels:' . $projectKey,
                        'manage_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => Channel::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyPath0763748b $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): Channel {
        /** @var Channel $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/channels/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_channels:' . $path->projectKey,
                        'manage_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Channel::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyChannelsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath0763748b $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Channel {
        /** @var Channel $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/channels/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_channels:' . $path->projectKey,
                        'view_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Channel::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyPath0763748b $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/channels/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_channels:' . $path->projectKey,
                        'view_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyChannelsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath0763748b $path,
        ChannelUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Channel {
        /** @var Channel $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/channels/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_channels:' . $path->projectKey,
                        'manage_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Channel::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
