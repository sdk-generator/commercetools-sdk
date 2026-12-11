<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class Trigger extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'actions',
        'resourceTypeId',
    ];

    /**
     * `Create` and `Update` requests are supported.
     */
    public \CommercetoolsSDK\Collections\ActionEnumArray $actions;
    /**
     * Valid [predicate](/api/predicates/query) that controls the conditions under which the API Extension is called. The Extension is not triggered when the specified condition is not fulfilled.
     */
    public string $condition;
    public \CommercetoolsSDK\Enums\ResourceTypeIdEnum $resourceTypeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'condition' => is_string($value) ? $this->condition = $value : parent::assignMember($name, $value),
            'resourceTypeId' => is_string($value) ? $this->resourceTypeId = \CommercetoolsSDK\Enums\ResourceTypeIdEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
