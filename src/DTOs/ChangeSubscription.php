<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Notification about changes to a resource. The payload format differs for resource [creation](ctp:api:type:ResourceCreatedDeliveryPayload),
 * [update](ctp:api:type:ResourceUpdatedDeliveryPayload),
 * and [deletion](ctp:api:type:ResourceDeletedDeliveryPayload).
 */
final class ChangeSubscription extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'resourceTypeId',
    ];

    public \CommercetoolsSDK\Enums\ChangeSubscriptionResourceTypeIdEnum $resourceTypeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'resourceTypeId' => is_string($value) ? $this->resourceTypeId = \CommercetoolsSDK\Enums\ChangeSubscriptionResourceTypeIdEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
