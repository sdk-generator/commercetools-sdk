<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * A Reference represents a loose reference to another resource in the same Project identified by its `id`. The `typeId` indicates the type of the referenced resource. Each resource type has its corresponding Reference type, like [ChannelReference](ctp:api:type:ChannelReference).  A referenced resource can be embedded through [Reference Expansion](/general-concepts#reference-expansion). The expanded reference is the value of an additional `obj` field then.
 */
class Reference extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'typeId',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'typeId';
    public const array DISCRIMINATOR_MAPPING = [
        'AssociateRoleReference' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\Reference',
        'AttributeGroupReference' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupReference',
        'BusinessUnitReference' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\Reference',
        'CartDiscountReference' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountReference',
        'CartReference' => 'CommercetoolsSDK\\DTOs\\Cart\\Reference',
        'CategoryReference' => 'CommercetoolsSDK\\DTOs\\Category\\Reference',
        'ChannelReference' => 'CommercetoolsSDK\\DTOs\\Channel\\Reference',
        'CustomObjectReference' => 'CommercetoolsSDK\\DTOs\\Custom\\ObjectReference',
        'CustomerEmailTokenReference' => 'CommercetoolsSDK\\DTOs\\Customer\\EmailTokenReference',
        'CustomerGroupReference' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupReference',
        'CustomerPasswordTokenReference' => 'CommercetoolsSDK\\DTOs\\Customer\\PasswordTokenReference',
        'CustomerReference' => 'CommercetoolsSDK\\DTOs\\Customer\\Reference',
        'DirectDiscountReference' => 'CommercetoolsSDK\\DTOs\\DirectDiscount\\Reference',
        'DiscountCodeReference' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeReference',
        'DiscountGroupReference' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupReference',
        'ExtensionReference' => 'CommercetoolsSDK\\DTOs\\Extension\\Reference',
        'InventoryEntryReference' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\Reference',
        'OrderEditReference' => 'CommercetoolsSDK\\DTOs\\Order\\EditReference',
        'OrderReference' => 'CommercetoolsSDK\\DTOs\\Order\\Reference',
        'PaymentMethodReference' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodReference',
        'PaymentReference' => 'CommercetoolsSDK\\DTOs\\Payment\\Reference',
        'ProductDiscountReference' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountReference',
        'ProductReference' => 'CommercetoolsSDK\\DTOs\\Product\\Reference',
        'ProductSelectionReference' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionReference',
        'ProductTailoringReference' => 'CommercetoolsSDK\\DTOs\\Product\\TailoringReference',
        'ProductTypeReference' => 'CommercetoolsSDK\\DTOs\\Product\\TypeReference',
        'QuoteReference' => 'CommercetoolsSDK\\DTOs\\Quote\\Reference',
        'QuoteRequestReference' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestReference',
        'RecurrencePolicyReference' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\Reference',
        'RecurringOrderReference' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\Reference',
        'ReservationReference' => 'CommercetoolsSDK\\DTOs\\ReservationReference',
        'ReviewReference' => 'CommercetoolsSDK\\DTOs\\Review\\Reference',
        'ShippingMethodReference' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\Reference',
        'ShoppingListReference' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\Reference',
        'StagedQuoteReference' => 'CommercetoolsSDK\\DTOs\\StagedQuoteReference',
        'StandalonePriceReference' => 'CommercetoolsSDK\\DTOs\\StandalonePrice\\Reference',
        'StateReference' => 'CommercetoolsSDK\\DTOs\\State\\Reference',
        'StoreReference' => 'CommercetoolsSDK\\DTOs\\Store\\Reference',
        'TaxCategoryReference' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\Reference',
        'TypeReference' => 'CommercetoolsSDK\\DTOs\\Type\\Reference',
        'VariantReference' => 'CommercetoolsSDK\\DTOs\\Variant\\Reference',
        'ZoneReference' => 'CommercetoolsSDK\\DTOs\\Zone\\Reference',
        'associate-role' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\Reference',
        'attribute-group' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupReference',
        'business-unit' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\Reference',
        'cart' => 'CommercetoolsSDK\\DTOs\\Cart\\Reference',
        'cart-discount' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountReference',
        'category' => 'CommercetoolsSDK\\DTOs\\Category\\Reference',
        'channel' => 'CommercetoolsSDK\\DTOs\\Channel\\Reference',
        'customer' => 'CommercetoolsSDK\\DTOs\\Customer\\Reference',
        'customer-email-token' => 'CommercetoolsSDK\\DTOs\\Customer\\EmailTokenReference',
        'customer-group' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupReference',
        'customer-password-token' => 'CommercetoolsSDK\\DTOs\\Customer\\PasswordTokenReference',
        'direct-discount' => 'CommercetoolsSDK\\DTOs\\DirectDiscount\\Reference',
        'discount-code' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeReference',
        'discount-group' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupReference',
        'extension' => 'CommercetoolsSDK\\DTOs\\Extension\\Reference',
        'inventory-entry' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\Reference',
        'key-value-document' => 'CommercetoolsSDK\\DTOs\\Custom\\ObjectReference',
        'order' => 'CommercetoolsSDK\\DTOs\\Order\\Reference',
        'order-edit' => 'CommercetoolsSDK\\DTOs\\Order\\EditReference',
        'payment' => 'CommercetoolsSDK\\DTOs\\Payment\\Reference',
        'payment-method' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodReference',
        'product' => 'CommercetoolsSDK\\DTOs\\Product\\Reference',
        'product-discount' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountReference',
        'product-selection' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionReference',
        'product-tailoring' => 'CommercetoolsSDK\\DTOs\\Product\\TailoringReference',
        'product-type' => 'CommercetoolsSDK\\DTOs\\Product\\TypeReference',
        'quote' => 'CommercetoolsSDK\\DTOs\\Quote\\Reference',
        'quote-request' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestReference',
        'recurrence-policy' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\Reference',
        'recurring-order' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\Reference',
        'reservation' => 'CommercetoolsSDK\\DTOs\\ReservationReference',
        'review' => 'CommercetoolsSDK\\DTOs\\Review\\Reference',
        'shipping-method' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\Reference',
        'shopping-list' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\Reference',
        'staged-quote' => 'CommercetoolsSDK\\DTOs\\StagedQuoteReference',
        'standalone-price' => 'CommercetoolsSDK\\DTOs\\StandalonePrice\\Reference',
        'state' => 'CommercetoolsSDK\\DTOs\\State\\Reference',
        'store' => 'CommercetoolsSDK\\DTOs\\Store\\Reference',
        'tax-category' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\Reference',
        'type' => 'CommercetoolsSDK\\DTOs\\Type\\Reference',
        'variant' => 'CommercetoolsSDK\\DTOs\\Variant\\Reference',
        'zone' => 'CommercetoolsSDK\\DTOs\\Zone\\Reference',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Unique ID of the referenced resource.
     */
    public string $id;
    public \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum $typeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'typeId' => is_string($value) ? $this->typeId = \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
