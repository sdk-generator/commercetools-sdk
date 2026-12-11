<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class AssociateModeChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'associateMode',
        'oldAssociateMode',
        'type',
    ];

    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $associateMode;
    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $oldAssociateMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associateMode' => is_string($value) ? $this->associateMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            'oldAssociateMode' => is_string($value) ? $this->oldAssociateMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
