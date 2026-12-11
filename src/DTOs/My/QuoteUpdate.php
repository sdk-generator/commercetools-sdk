<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class QuoteUpdate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'actions',
        'version',
    ];

    /**
     * Update actions to be performed on the [Quote](ctp:api:type:Quote).
     */
    public \CommercetoolsSDK\Collections\My\QuoteUpdateActionArray $actions;
    /**
     * Expected version of the [Quote](ctp:api:type:Quote) to which the changes should be applied.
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
