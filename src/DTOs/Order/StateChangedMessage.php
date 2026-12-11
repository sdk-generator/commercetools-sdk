<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class StateChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'orderState',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
