<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Event;

/**
 * For EventSubscription, the format of the payload is custom for each specific notification.
 */
final class Subscription extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'resourceTypeId',
    ];

    public \CommercetoolsSDK\Enums\SubscriptionResourceTypeId\EventEnum $resourceTypeId;
    /**
     * Must contain valid event types for the resource.
     * For example, for resource type `import-api` the event type `ImportContainerCreated` is valid.
     * If no `types` are given, the Subscription will receive all events for the defined resource type.
     */
    public \CommercetoolsSDK\Collections\Type\EventEnumArray $types;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'resourceTypeId' => is_string($value) ? $this->resourceTypeId = \CommercetoolsSDK\Enums\SubscriptionResourceTypeId\EventEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
