<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

/**
 * Specify the Attribute to be created with the [ProductTypeDraft](ctp:api:type:ProductTypeDraft).
 */
final class DefinitionDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'isRequired',
        'label',
        'name',
        'type',
    ];

    protected const array VALIDATION = [
        'name' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Specifies how an Attribute or a combination of Attributes should be validated across all variants of a Product.
     * If the Attribute is defined at Product level, then `attributeConstraint` must be `None`. Otherwise, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public \CommercetoolsSDK\Enums\ConstraintEnum $attributeConstraint;
    /**
     * Provides a visual representation directive for values of this Attribute (only relevant for [AttributeTextType](ctp:api:type:AttributeTextType) and [AttributeLocalizableTextType](ctp:api:type:AttributeLocalizableTextType)).
     */
    public \CommercetoolsSDK\Enums\InputHintEnum $inputHint;
    public \CommercetoolsSDK\DTOs\LocalizedString $inputTip;
    /**
     * Whether the Attribute is required to have a value on a [ProductVariant](ctp:api:type:ProductVariant).
     */
    public bool $isRequired;
    /**
     * Set as `true` if you want the Attribute's values to be available in the [Product Search](/api/projects/product-search) or the [Product Projection Search](/api/projects/product-projection-search) API and can be used in full-text search queries, filters, and facets.
     * If an Attribute's `level` is set as `Product`, then Product Projection Search does **not support** the Attribute.
     * To use the Attribute in search, filters, or facets, set `isSearchable` to `true` for all AttributeDefinitions with the same `name` across different ProductTypes.
     * If the `isSearchable` values are different, the Attribute isn't available for search, filters, or facets.
     *
     * Which exact features are available with this flag depends on the specific [AttributeType](ctp:api:type:AttributeType).
     * The maximum size of a searchable field is **restricted** by the [Field content size limit](/api/limits#field-content-size).
     * This constraint is enforced at both Product creation and Product update.
     * If the length of the input exceeds the maximum size, an [InvalidField](ctp:api:type:InvalidFieldError) error is returned.
     */
    public bool $isSearchable;
    public \CommercetoolsSDK\DTOs\LocalizedString $label;
    /**
     * Specifies whether the Attribute is defined at the Product or Variant level.
     */
    public \CommercetoolsSDK\Enums\LevelEnum $level;
    /**
     * User-defined name of the Attribute that must be unique within the ProductType.
     *
     * To use the same `name` in multiple ProductTypes, each AttributeDefinition must have the same `type`; otherwise, an [AttributeDefinitionTypeConflict](ctp:api:type:AttributeDefinitionTypeConflictError) error is returned.
     * For `enum` or `lenum` Types and sets of these AttributeTypes, the enum values can be different for each ProductType.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    /**
     * Whether the Attribute value is copied onto the [LineItem](ctp:api:type:LineItem) when the Product is added to a Cart.
     * When `false`, the Attribute value is excluded from the Line Item variant. Line Items already in a Cart are not immediately affected by a change to this value. Existing Line Items are updated the next time their Product data is refreshed, such as when a [Recalculate](ctp:api:type:CartRecalculateAction) update action is performed with `updateProductData` set to `true`, or on a Cart update that triggers an API Extension. Replicating a Cart creates a new Cart that contains the current Product data; it does not update the original Cart.
     *
     * When `savedToLineItem` is `false`, [LineItem predicates](/api/projects/predicates#lineitem-field-identifiers) that reference this Attribute, such as those in Cart Discounts and Shipping Methods, evaluate as if the Attribute is not set.
     */
    public bool $savedToLineItem;
    public \CommercetoolsSDK\DTOs\Attribute\Type $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributeConstraint' => is_string($value) ? $this->attributeConstraint = \CommercetoolsSDK\Enums\ConstraintEnum::from($value) : parent::assignMember($name, $value),
            'inputHint' => is_string($value) ? $this->inputHint = \CommercetoolsSDK\Enums\InputHintEnum::from($value) : parent::assignMember($name, $value),
            'isRequired' => is_bool($value) ? $this->isRequired = $value : parent::assignMember($name, $value),
            'isSearchable' => is_bool($value) ? $this->isSearchable = $value : parent::assignMember($name, $value),
            'level' => is_string($value) ? $this->level = \CommercetoolsSDK\Enums\LevelEnum::from($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'savedToLineItem' => is_bool($value) ? $this->savedToLineItem = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Attribute\Type($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
