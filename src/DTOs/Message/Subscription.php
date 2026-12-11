<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Message;

/**
 * Messages will be delivered even if the Messages API [is not enabled](/api/projects/messages#enable-querying-messages-via-the-api).
 *
 * For MessageSubscriptions, the format of the payload is [MessageDeliveryPayload](ctp:api:type:MessageDeliveryPayload).
 */
final class Subscription extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'resourceTypeId',
    ];

    public \CommercetoolsSDK\Enums\SubscriptionResourceTypeId\MessageEnum $resourceTypeId;
    /**
     * Must contain valid message types for the resource. For example, for resource type `product` the message type `ProductPublished` is valid.
     * If no `types` of messages are given, the Subscription will receive all messages for this resource.
     */
    public \TypedArray\StringArray $types;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'resourceTypeId' => is_string($value) ? $this->resourceTypeId = \CommercetoolsSDK\Enums\SubscriptionResourceTypeId\MessageEnum::from($value) : parent::assignMember($name, $value),
            'types' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->types = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
