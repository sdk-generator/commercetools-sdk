<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me;

final class Customers extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/in-business-unit/key={businessUnitKey}/me/customers [operationId: post.by.projectKey.in-business-unit.key={businessUnitKey}.me.customers] */
    /**
     * Create an Associate in a Business Unit
     *
     * The My Business Unit endpoint does not support assigning existing Customers to a Business Unit.
     * Associates with the `UpdateAssociates` [Permission](ctp:api:type:Permission) can use this endpoint to create a new Customer and associate it with the Business Unit.
     * If the required [Permission](ctp:api:type:Permission) is missing, an [AssociateMissingPermission](ctp:api:type:AssociateMissingPermissionError) error is returned.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me\Customers $identifier, \CommercetoolsSDK\DTOs\My\BusinessUnitAssociateDraft $body): \CommercetoolsSDK\DTOs\Customer\SignInResult
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me\Customers::class)->post($identifier, $body);
    }
}
