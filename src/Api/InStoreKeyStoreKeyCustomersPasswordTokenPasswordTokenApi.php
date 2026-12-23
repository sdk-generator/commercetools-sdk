<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Customer, ErrorResponse};
use \CommercetoolsSDK\Headers\GetByProjectKeyInStoreKeyStoreKeyCustomersPasswordTokenPasswordTokenResponse200Headers;
use \CommercetoolsSDK\Path\PasswordTokenProjectKeyStoreKeyPath;
use \CommercetoolsSDK\Query\ExpandQuery5747c32a;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyCustomersPasswordTokenPasswordTokenApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyCustomersPasswordTokenPasswordTokenResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        PasswordTokenProjectKeyStoreKeyPath $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/customers/password-token={passwordToken}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $path->projectKey,
                        'view_customers:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => Customer::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
