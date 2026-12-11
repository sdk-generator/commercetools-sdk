<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

class ReturnItem extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'paymentState',
        'quantity',
        'shipmentState',
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'CustomLineItemReturnItem' => 'CommercetoolsSDK\\DTOs\\Custom\\LineItemReturnItem',
        'LineItemReturnItem' => 'CommercetoolsSDK\\DTOs\\LineItem\\ReturnItem',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * User-defined description for the return.
     */
    public string $comment;
    /**
     * Date and time (UTC) the Return Item was initially created.
     * Format: date-time
     */
    public string $createdAt;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Unique identifier of the Return Item.
     */
    public string $id;
    /**
     * User-defined identifier of the Return Item. Unique among Return Items in the Order.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Date and time (UTC) the Return Item was last updated.
     * Format: date-time
     */
    public string $lastModifiedAt;
    public \CommercetoolsSDK\Enums\ReturnPaymentStateEnum $paymentState;
    /**
     * Quantity of Line Items or Custom Line Items returned.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\Enums\ReturnShipmentStateEnum $shipmentState;
    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'comment' => is_string($value) ? $this->comment = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lastModifiedAt' => is_string($value) ? $this->lastModifiedAt = $value : parent::assignMember($name, $value),
            'paymentState' => is_string($value) ? $this->paymentState = \CommercetoolsSDK\Enums\ReturnPaymentStateEnum::from($value) : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'shipmentState' => is_string($value) ? $this->shipmentState = \CommercetoolsSDK\Enums\ReturnShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
