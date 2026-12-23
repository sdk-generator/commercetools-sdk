<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{AssociateRole, AssociateRoleUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyAssociateRolesKeyKeyResponse200Headers, PostByProjectKeyAssociateRolesKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath4f16cd29;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AssociateRolesKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPath4f16cd29 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): AssociateRole {
        /** @var AssociateRole $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/associate-roles/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_associate_roles:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => AssociateRole::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyAssociateRolesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath4f16cd29 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): AssociateRole {
        /** @var AssociateRole $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/associate-roles/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_associate_roles:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => AssociateRole::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPath4f16cd29 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/associate-roles/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_associate_roles:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyAssociateRolesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath4f16cd29 $path,
        AssociateRoleUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): AssociateRole {
        /** @var AssociateRole $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/associate-roles/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_associate_roles:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => AssociateRole::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
