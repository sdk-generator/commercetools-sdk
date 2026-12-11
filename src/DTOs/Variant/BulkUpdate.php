<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * The request body for a bulk update of Variants.
 */
final class BulkUpdate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'actions',
        'items',
    ];

    protected const array VALIDATION = [
        'actions' => [
            'maxItems' => 1,
        ],
        'items' => [
            'maxItems' => 1000,
        ],
    ];

    /**
     * The update action to apply to each Variant. Only [Publish](ctp:api:type:VariantPublishAction) and [Unpublish](ctp:api:type:VariantUnpublishAction) actions are supported.
     * An empty array results in a no-op: all items are returned as successful with no changes applied.
     */
    public \CommercetoolsSDK\Collections\Variant\UpdateActionArray $actions {
        set {
            $this->assigning('actions', $value);
            $this->actions = $value;
        }
    }
    /**
     * List of Variants to update. Each item must identify the Variant by `id` or `key`.
     */
    public \CommercetoolsSDK\Collections\Variant\BulkUpdateItemArray $items {
        set {
            $this->assigning('items', $value);
            $this->items = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'actions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->actions = new \CommercetoolsSDK\Collections\Variant\UpdateActionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Variant\UpdateAction::class)) : parent::assignMember($name, $value),
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \CommercetoolsSDK\Collections\Variant\BulkUpdateItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Variant\BulkUpdateItem::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
