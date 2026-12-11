<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class QuoteRequestUpdate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'actions',
        'version',
    ];

    public \CommercetoolsSDK\Collections\My\QuoteRequestUpdateActionArray $actions;
    /**
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'actions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->actions = new \CommercetoolsSDK\Collections\My\QuoteRequestUpdateActionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\My\QuoteRequestUpdateAction::class)) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
