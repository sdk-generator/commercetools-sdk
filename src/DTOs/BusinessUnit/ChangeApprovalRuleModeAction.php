<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class ChangeApprovalRuleModeAction extends \CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'approvalRuleMode',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $approvalRuleMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvalRuleMode' => is_string($value) ? $this->approvalRuleMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
