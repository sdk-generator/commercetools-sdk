<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ApplyDeltaToLineItemShippingDetailsTargetsAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'targetsDelta',
    ];

    /**
     * `id` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemId;
    /**
     * `key` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemKey;
    /**
     * Using positive or negative quantities increases or decreases the number of items shipped to an address.
     */
    public \CommercetoolsSDK\Collections\ItemShipping\TargetArray $targetsDelta;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            'targetsDelta' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->targetsDelta = new \CommercetoolsSDK\Collections\ItemShipping\TargetArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ItemShipping\Target::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
