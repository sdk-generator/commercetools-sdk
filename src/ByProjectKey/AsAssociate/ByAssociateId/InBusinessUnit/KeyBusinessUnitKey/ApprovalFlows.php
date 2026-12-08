<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey;

final class ApprovalFlows extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-flows [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.approval-flows] */
    /**
     * Query ApprovalFlows in BusinessUnit
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows\Get $query = null): \CommercetoolsSDK\DTOs\Approval\FlowPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows::class)->get($identifier, $query);
    }

    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-flows/{ID} [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.approval-flows.by.ID] */
    /**
     * Get ApprovalFlow in BusinessUnit
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Approval\Flow
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows::class)->getByID($identifier, $query);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-flows/{ID} [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.approval-flows.by.ID] */
    /**
     * Update ApprovalFlow in BusinessUnit
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows\ByID $identifier, \CommercetoolsSDK\DTOs\Approval\FlowUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Approval\Flow
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows::class)->postByID($identifier, $body, $query);
    }
}
