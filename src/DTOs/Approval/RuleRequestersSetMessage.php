<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class RuleRequestersSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'oldRequesters',
        'requesters',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * RuleRequester of the [ApprovalRule](ctp:api:type:ApprovalRule) after the [Set Requester](ctp:api:type:ApprovalRuleSetRequestersAction) update action.
     */
    public \CommercetoolsSDK\Collections\Rule\RequesterArray $oldRequesters;
    /**
     * RuleRequester of the [ApprovalRule](ctp:api:type:ApprovalRule) after the [Set Requester](ctp:api:type:ApprovalRuleSetRequestersAction) update action.
     */
    public \CommercetoolsSDK\Collections\Rule\RequesterArray $requesters;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldRequesters' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->oldRequesters = new \CommercetoolsSDK\Collections\Rule\RequesterArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\Requester::class)) : parent::assignMember($name, $value),
            'requesters' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->requesters = new \CommercetoolsSDK\Collections\Rule\RequesterArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\Requester::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
