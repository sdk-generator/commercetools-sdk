<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/key={key} [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.approval-rules.key={key}] */
    /**
     * Get ApprovalRule in BusinessUnit by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Approval\Rule
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey::class)->get($identifier, $query);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/key={key} [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.approval-rules.key={key}] */
    /**
     * Update ApprovalRule in BusinessUnit by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey $identifier, \CommercetoolsSDK\DTOs\Approval\RuleUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Approval\Rule
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey::class)->post($identifier, $body, $query);
    }
}
