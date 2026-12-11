<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class AssociateModeChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'associateMode',
        'createdAt',
        'id',
        'lastModifiedAt',
        'oldAssociateMode',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
