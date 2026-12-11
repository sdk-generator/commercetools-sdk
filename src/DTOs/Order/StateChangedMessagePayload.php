<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class StateChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'orderState',
        'type',
    ];

    public \CommercetoolsSDK\Enums\State\OrderEnum $oldOrderState;
    public \CommercetoolsSDK\Enums\State\OrderEnum $orderState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldOrderState' => is_string($value) ? $this->oldOrderState = \CommercetoolsSDK\Enums\State\OrderEnum::from($value) : parent::assignMember($name, $value),
            'orderState' => is_string($value) ? $this->orderState = \CommercetoolsSDK\Enums\State\OrderEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
