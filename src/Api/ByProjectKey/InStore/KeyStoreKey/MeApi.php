<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Customer, ErrorResponse, MyCustomerUpdate};
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Me;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\Me\{Delete, Get};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MeApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        Me $path,
        Delete $query,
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
        Me $path,
        string $scopeId,
        ?Get $query = null,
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
        Me $path,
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
