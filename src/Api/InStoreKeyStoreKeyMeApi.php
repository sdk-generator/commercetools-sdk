<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Customer, ErrorResponse, MyCustomerUpdate};
use \CommercetoolsSDK\Path\ProjectKeyStoreKeyPath;
use \CommercetoolsSDK\Query\{VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c, VersionQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyMeApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        ProjectKeyStoreKeyPath $path,
        VersionQuery $query,
        string $scopeId,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/in-store/key={storeKey}/me',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_profile:' . $path->projectKey,
                        'manage_my_profile:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => Customer::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByProjectKey(
        ProjectKeyStoreKeyPath $path,
        string $scopeId,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Connector $connector = null,
    ): Customer {
        return self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/me',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_profile:' . $path->projectKey,
                        'manage_my_profile:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => Customer::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByProjectKey(
        ProjectKeyStoreKeyPath $path,
        MyCustomerUpdate $body,
        string $scopeId,
        ?Connector $connector = null,
    ): Customer {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/me',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_profile:' . $path->projectKey,
                        'manage_my_profile:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => Customer::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
