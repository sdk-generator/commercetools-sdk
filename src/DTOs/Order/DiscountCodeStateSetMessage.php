<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class DiscountCodeStateSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'discountCode',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'state',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Discount\CodeReference $discountCode;
    public \CommercetoolsSDK\Enums\CodeStateEnum $oldState;
    public \CommercetoolsSDK\Enums\CodeStateEnum $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldState' => is_string($value) ? $this->oldState = \CommercetoolsSDK\Enums\CodeStateEnum::from($value) : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\CodeStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
