<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ApplyDeltaToCustomLineItemShippingDetailsTargetsAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'targetsDelta',
    ];

    /**
     * `id` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemId;
    /**
     * `key` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemKey;
    /**
     * Using positive or negative quantities increases or decreases the number of items shipped to an address.
     */
    public \CommercetoolsSDK\Collections\ItemShipping\TargetArray $targetsDelta;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            'targetsDelta' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->targetsDelta = new \CommercetoolsSDK\Collections\ItemShipping\TargetArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ItemShipping\Target::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
