<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, PaymentMethod, PaymentMethodUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyPaymentMethodsKeyKeyResponse200Headers, PostByProjectKeyPaymentMethodsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath0e7fbc29;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PaymentMethodsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPath0e7fbc29 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): PaymentMethod {
        /** @var PaymentMethod $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/payment-methods/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_payment_methods:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => PaymentMethod::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyPaymentMethodsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath0e7fbc29 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): PaymentMethod {
        /** @var PaymentMethod $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/payment-methods/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_payment_methods:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => PaymentMethod::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPath0e7fbc29 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/payment-methods/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_payment_methods:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyPaymentMethodsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath0e7fbc29 $path,
        PaymentMethodUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): PaymentMethod {
        /** @var PaymentMethod $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/payment-methods/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_payment_methods:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => PaymentMethod::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
