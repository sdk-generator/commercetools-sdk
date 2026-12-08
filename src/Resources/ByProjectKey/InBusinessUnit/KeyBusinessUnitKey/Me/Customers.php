<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me;

final class Customers extends \CommercetoolsSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-business-unit/key={businessUnitKey}/me/customers',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_business_units:{projectKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer\\SignInResult',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\My\\BusinessUnitAssociateDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create an Associate in a Business Unit
     *
     * The My Business Unit endpoint does not support assigning existing Customers to a Business Unit.
     * Associates with the `UpdateAssociates` [Permission](ctp:api:type:Permission) can use this endpoint to create a new Customer and associate it with the Business Unit.
     * If the required [Permission](ctp:api:type:Permission) is missing, an [AssociateMissingPermission](ctp:api:type:AssociateMissingPermissionError) error is returned.
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me\Customers $identifier, \CommercetoolsSDK\DTOs\My\BusinessUnitAssociateDraft $body): \CommercetoolsSDK\DTOs\Customer\SignInResult
    {
        /** @var \CommercetoolsSDK\DTOs\Customer\SignInResult $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body);
        return $result;
    }
}
