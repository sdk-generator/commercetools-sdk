<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class RuleUpdate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'actions',
        'version',
    ];

    /**
     * Update actions to be performed on the [ApprovalRule](ctp:api:type:ApprovalRule).
     */
    public \CommercetoolsSDK\Collections\Approval\RuleUpdateActionArray $actions;
    /**
     * Expected version of the [ApprovalRule](ctp:api:type:ApprovalRule) to which the changes should be applied.
     * If the expected version does not match the actual version, a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error will be returned.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
