<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\CheckoutPayment;

/**
 * Generated when an attempt to cancel a payment authorization fails in Checkout. This could happen if the authorization has already been expired, been captured already or no longer valid.
 */
final class CancelAuthorizationFailedEvent extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'data',
        'id',
        'notificationType',
        'resourceType',
        'type',
    ];

    /**
     * Date and time (UTC) the Event was generated.
     * Format: date-time
     */
    public string $createdAt;
    public \CommercetoolsSDK\DTOs\CheckoutMessagePaymentsPayloadBaseData $data;
    /**
     * Unique identifier of the Event.
     */
    public string $id;
    public \CommercetoolsSDK\Enums\NotificationTypeEnum $notificationType;
    /**
     * Resource types supported by [EventSubscriptions](ctp:api:type:EventSubscription).
     */
    public \CommercetoolsSDK\Enums\SubscriptionResourceTypeId\EventEnum $resourceType;
    public \CommercetoolsSDK\Enums\Type\EventEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'data' => $value instanceof \stdClass ? $this->data = new \CommercetoolsSDK\DTOs\CheckoutMessagePaymentsPayloadBaseData($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'notificationType' => is_string($value) ? $this->notificationType = \CommercetoolsSDK\Enums\NotificationTypeEnum::from($value) : parent::assignMember($name, $value),
            'resourceType' => is_string($value) ? $this->resourceType = \CommercetoolsSDK\Enums\SubscriptionResourceTypeId\EventEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Type\EventEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
