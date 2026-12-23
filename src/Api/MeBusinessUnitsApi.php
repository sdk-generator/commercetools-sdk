<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    BusinessUnitPagedQueryResponse, Company, Division, ErrorResponse, MyBusinessUnitUpdate, MyDivisionDraft
};
use \CommercetoolsSDK\DTOs\MyBusinessUnitDraft\Option2;
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyMeBusinessUnitsByIDResponse200Headers, GetByProjectKeyMeBusinessUnitsResponse200Headers,
    PostByProjectKeyMeBusinessUnitsByIDResponse200Headers, PostByProjectKeyMeBusinessUnitsResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath2771a995;
use \CommercetoolsSDK\Query\{ExpandQuerydd534b31, GetByProjectKeyMeBusinessUnitsQuery, WhereQuery1fe1e1f6};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class MeBusinessUnitsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyMeBusinessUnitsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        string $scopeId,
        ?GetByProjectKeyMeBusinessUnitsQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): BusinessUnitPagedQueryResponse {
        /** @var BusinessUnitPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/business-units',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_business_units:' . $projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => BusinessUnitPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        string $scopeId,
        ?WhereQuery1fe1e1f6 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/me/business-units',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_business_units:' . $projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyMeBusinessUnitsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        MyDivisionDraft|Option2 $body,
        string $scopeId,
        ?ExpandQuerydd534b31 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Company|Division {
        /** @var Company|Division $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/business-units',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_business_units:' . $projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [201 => new Discriminator('unitType', ['Company' => Company::class, 'Division' => Division::class])],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyMeBusinessUnitsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath2771a995 $path,
        string $scopeId,
        ?ExpandQuerydd534b31 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Company|Division {
        /** @var Company|Division $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/business-units/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_business_units:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => new Discriminator('unitType', ['Company' => Company::class, 'Division' => Division::class]), 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyPath2771a995 $path,
        string $scopeId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/me/business-units/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_business_units:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyMeBusinessUnitsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath2771a995 $path,
        MyBusinessUnitUpdate $body,
        string $scopeId,
        ?ExpandQuerydd534b31 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Company|Division {
        /** @var Company|Division $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/business-units/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_business_units:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => new Discriminator('unitType', ['Company' => Company::class, 'Division' => Division::class]), 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
