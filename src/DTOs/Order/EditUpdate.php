<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditUpdate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'actions',
        'version',
    ];

    /**
     * Update actions to be performed on the Order Edit.
     */
    public \CommercetoolsSDK\Collections\Order\EditUpdateActionArray $actions;
    /**
     * Whether the Order Edit is applied on the [Order](ctp:api:type:Order) without persisting it.
     */
    public bool $dryRun;
    /**
     * Expected version of the Order Edit on which the changes should be applied.
     * If the expected version does not match the actual version, a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error will be returned.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'dryRun' => is_bool($value) ? $this->dryRun = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
