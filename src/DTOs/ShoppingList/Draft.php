<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShoppingList;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'deleteDaysAfterLastModification' => [
            'minimum' => 1,
            'maximum' => 365250,
        ],
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Identifies ShoppingLists belonging to an [anonymous session](ctp:api:type:AnonymousSession).
     */
    public string $anonymousId;
    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $businessUnit;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\Customer\ResourceIdentifier $customer;
    /**
     * Number of days after the last modification before a ShoppingList is deleted. If not set, the [default value](ctp:api:type:ShoppingListsConfiguration) configured in the [Project](ctp:api:type:Project) is used.
     * Format: int64
     */
    public int $deleteDaysAfterLastModification {
        set {
            $this->assigning('deleteDaysAfterLastModification', $value);
            $this->deleteDaysAfterLastModification = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * User-defined unique identifier for the ShoppingList.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Line Items (containing Products) to add to the ShoppingList.
     */
    public \CommercetoolsSDK\Collections\ShoppingList\LineItemDraftArray $lineItems;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    public \CommercetoolsSDK\DTOs\Store\ResourceIdentifier $store;
    /**
     * Line Items (containing text values) to add to the ShoppingList.
     */
    public \CommercetoolsSDK\Collections\Text\LineItemDraftArray $textLineItems;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'deleteDaysAfterLastModification' => is_int($value) ? $this->deleteDaysAfterLastModification = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lineItems = new \CommercetoolsSDK\Collections\ShoppingList\LineItemDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ShoppingList\LineItemDraft::class)) : parent::assignMember($name, $value),
            'textLineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->textLineItems = new \CommercetoolsSDK\Collections\Text\LineItemDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Text\LineItemDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
