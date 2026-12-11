<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class StateChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'state',
        'type',
    ];

    public \CommercetoolsSDK\Enums\State\RecurringOrderEnum $oldState;
    public \CommercetoolsSDK\Enums\State\RecurringOrderEnum $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldState' => is_string($value) ? $this->oldState = \CommercetoolsSDK\Enums\State\RecurringOrderEnum::from($value) : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\State\RecurringOrderEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
