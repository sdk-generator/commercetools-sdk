<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Quote, QuoteUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyQuotesKeyKeyResponse200Headers,
    PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyQuotesKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\AssociateIdBusinessUnitKeyKeyProjectKeyPathd119b93d;
use \CommercetoolsSDK\Query\ExpandQuery5747c32a;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AsAssociateInBusinessUnitKeyBusinessUnitKeyQuotesKeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyQuotesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyKeyProjectKeyPathd119b93d $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Quote {
        /** @var Quote $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_quotes:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Quote::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyKeyProjectKeyPathd119b93d $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_quotes:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyQuotesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyKeyProjectKeyPathd119b93d $path,
        QuoteUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Quote {
        /** @var Quote $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_quotes:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Quote::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
