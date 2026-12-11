<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class ApprovalRuleModeChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'approvalRuleMode',
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $approvalRuleMode;
    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $oldApprovalRuleMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvalRuleMode' => is_string($value) ? $this->approvalRuleMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            'oldApprovalRuleMode' => is_string($value) ? $this->oldApprovalRuleMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
