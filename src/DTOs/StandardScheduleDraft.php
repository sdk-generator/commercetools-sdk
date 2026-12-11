<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StandardScheduleDraft extends \CommercetoolsSDK\DTOs\RecurrencePolicy\ScheduleDraft
{
    public const array REQUIRED_FIELDS = [
        'intervalUnit',
        'type',
        'value',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\IntervalUnitEnum $intervalUnit;
    /**
     * Number of intervals between orders.
     * Format: int64
     */
    public int $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'intervalUnit' => is_string($value) ? $this->intervalUnit = \CommercetoolsSDK\Enums\IntervalUnitEnum::from($value) : parent::assignMember($name, $value),
            'value' => is_int($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
