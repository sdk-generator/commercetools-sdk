<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ChangeCustomLineItemPriceModeAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'mode',
    ];

    /**
     * `id` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemId;
    /**
     * `key` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemKey;
    public \CommercetoolsSDK\Enums\LineItemPriceModeEnum $mode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = \CommercetoolsSDK\Enums\LineItemPriceModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
