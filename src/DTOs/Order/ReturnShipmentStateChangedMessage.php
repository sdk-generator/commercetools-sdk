<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class ReturnShipmentStateChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'returnItemId',
        'returnShipmentState',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Unique identifier of the [ReturnItem](ctp:api:type:ReturnItem).
     */
    public string $returnItemId;
    public \CommercetoolsSDK\Enums\ReturnShipmentStateEnum $returnShipmentState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'returnItemId' => is_string($value) ? $this->returnItemId = $value : parent::assignMember($name, $value),
            'returnShipmentState' => is_string($value) ? $this->returnShipmentState = \CommercetoolsSDK\Enums\ReturnShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
