<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Payment, PaymentUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyPaymentsKeyKeyResponse200Headers, PostByProjectKeyPaymentsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPathf498424d;
use \CommercetoolsSDK\Query\{DataErasureExpandVersionQuery5f28cdd2, ExpandQuery5747c32a};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PaymentsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPathf498424d $path,
        DataErasureExpandVersionQuery5f28cdd2 $query,
        ?Connector $connector = null,
    ): Payment {
        /** @var Payment $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/payments/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_payments:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Payment::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyPaymentsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathf498424d $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Payment {
        /** @var Payment $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/payments/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_payments:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Payment::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPathf498424d $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/payments/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_payments:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyPaymentsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPathf498424d $path,
        PaymentUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Payment {
        /** @var Payment $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/payments/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_payments:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Payment::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
