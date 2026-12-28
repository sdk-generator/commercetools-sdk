<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomerSignInResult, MyBusinessUnitAssociateDraft};
use \CommercetoolsSDK\Path\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me\Customers;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CustomersApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        Customers $path,
        MyBusinessUnitAssociateDraft $body,
        ?Connector $connector = null,
    ): CustomerSignInResult {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-business-unit/key={businessUnitKey}/me/customers',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_business_units:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [201 => CustomerSignInResult::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
