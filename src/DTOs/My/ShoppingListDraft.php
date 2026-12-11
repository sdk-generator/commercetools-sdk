<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

/**
 * A [MyShoppingListDraft](ctp:api:type:MyShoppingListDraft) is the object submitted as payload to the [Create MyShoppingList request](ctp:api:endpoint:/{projectKey}/me/shopping-lists:POST).
 * The `customer` field of [ShoppingList](ctp:api:type:ShoppingList) is automatically set with
 * a [password flow token](/authorization#password-flow).
 * The `anonymousId` is automatically set with a [token for an anonymous session](/authorization#tokens-for-anonymous-sessions).
 * The `key` and `slug` fields can not be set.
 */
final class ShoppingListDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'deleteDaysAfterLastModification' => [
            'minimum' => 1,
            'maximum' => 365250,
        ],
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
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
     * [Line Items](ctp:api:type:ShoppingListLineItem) (containing Products) to add to the ShoppingList.
     */
    public \CommercetoolsSDK\Collections\ShoppingList\LineItemDraftArray $lineItems;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\Store\ResourceIdentifier $store;
    /**
     * [Line Items](ctp:api:type:TextLineItem) (containing text values) to add to the ShoppingList.
     */
    public \CommercetoolsSDK\Collections\Text\LineItemDraftArray $textLineItems;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'deleteDaysAfterLastModification' => is_int($value) ? $this->deleteDaysAfterLastModification = $value : parent::assignMember($name, $value),
            'lineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lineItems = new \CommercetoolsSDK\Collections\ShoppingList\LineItemDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ShoppingList\LineItemDraft::class)) : parent::assignMember($name, $value),
            'textLineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->textLineItems = new \CommercetoolsSDK\Collections\Text\LineItemDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Text\LineItemDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
