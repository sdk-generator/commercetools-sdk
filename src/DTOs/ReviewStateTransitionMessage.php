<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ReviewStateTransitionMessage extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public CreatedBy $createdBy;

    public LastModifiedBy $lastModifiedBy;

    #[Discriminator('typeId', ['associate-role' => AssociateRoleReference::class, 'attribute-group' => AttributeGroupReference::class, 'business-unit' => BusinessUnitReference::class, 'cart' => CartReference::class, 'cart-discount' => CartDiscountReference::class, 'category' => CategoryReference::class, 'channel' => ChannelReference::class, 'customer' => CustomerReference::class, 'customer-email-token' => CustomerEmailTokenReference::class, 'customer-group' => CustomerGroupReference::class, 'customer-password-token' => CustomerPasswordTokenReference::class, 'direct-discount' => DirectDiscountReference::class, 'discount-code' => DiscountCodeReference::class, 'discount-group' => DiscountGroupReference::class, 'extension' => ExtensionReference::class, 'inventory-entry' => InventoryEntryReference::class, 'key-value-document' => CustomObjectReference::class, 'order' => OrderReference::class, 'order-edit' => OrderEditReference::class, 'payment' => PaymentReference::class, 'payment-method' => PaymentMethodReference::class, 'product' => ProductReference::class, 'product-discount' => ProductDiscountReference::class, 'product-selection' => ProductSelectionReference::class, 'product-tailoring' => ProductTailoringReference::class, 'product-type' => ProductTypeReference::class, 'quote' => QuoteReference::class, 'quote-request' => QuoteRequestReference::class, 'recurrence-policy' => RecurrencePolicyReference::class, 'recurring-order' => RecurringOrderReference::class, 'reservation' => ReservationReference::class, 'review' => ReviewReference::class, 'shipping-method' => ShippingMethodReference::class, 'shopping-list' => ShoppingListReference::class, 'staged-quote' => StagedQuoteReference::class, 'standalone-price' => StandalonePriceReference::class, 'state' => StateReference::class, 'store' => StoreReference::class, 'tax-category' => TaxCategoryReference::class, 'type' => TypeReference::class, 'variant' => VariantReference::class, 'zone' => ZoneReference::class]), Required]
    public AssociateRoleReference|AttributeGroupReference|BusinessUnitReference|CartDiscountReference|CartReference|CategoryReference|ChannelReference|CustomObjectReference|CustomerEmailTokenReference|CustomerGroupReference|CustomerPasswordTokenReference|CustomerReference|DirectDiscountReference|DiscountCodeReference|DiscountGroupReference|ExtensionReference|InventoryEntryReference|OrderEditReference|OrderReference|PaymentMethodReference|PaymentReference|ProductDiscountReference|ProductReference|ProductSelectionReference|ProductTailoringReference|ProductTypeReference|QuoteReference|QuoteRequestReference|RecurrencePolicyReference|RecurringOrderReference|ReservationReference|ReviewReference|ShippingMethodReference|ShoppingListReference|StagedQuoteReference|StandalonePriceReference|StateReference|StoreReference|TaxCategoryReference|TypeReference|VariantReference|ZoneReference $resource;

    public UserProvidedIdentifiers $resourceUserProvidedIdentifiers;

    #[Required]
    public int $resourceVersion;

    #[Required]
    public int $sequenceNumber;

    #[Required]
    public string $type;

    #[Required]
    public bool $force;

    #[Required]
    public bool $newIncludedInStatistics;

    #[Required]
    public StateReference $newState;

    #[Required]
    public bool $oldIncludedInStatistics;

    public StateReference $oldState;

    #[Discriminator('typeId', ['associate-role' => AssociateRoleReference::class, 'attribute-group' => AttributeGroupReference::class, 'business-unit' => BusinessUnitReference::class, 'cart' => CartReference::class, 'cart-discount' => CartDiscountReference::class, 'category' => CategoryReference::class, 'channel' => ChannelReference::class, 'customer' => CustomerReference::class, 'customer-email-token' => CustomerEmailTokenReference::class, 'customer-group' => CustomerGroupReference::class, 'customer-password-token' => CustomerPasswordTokenReference::class, 'direct-discount' => DirectDiscountReference::class, 'discount-code' => DiscountCodeReference::class, 'discount-group' => DiscountGroupReference::class, 'extension' => ExtensionReference::class, 'inventory-entry' => InventoryEntryReference::class, 'key-value-document' => CustomObjectReference::class, 'order' => OrderReference::class, 'order-edit' => OrderEditReference::class, 'payment' => PaymentReference::class, 'payment-method' => PaymentMethodReference::class, 'product' => ProductReference::class, 'product-discount' => ProductDiscountReference::class, 'product-selection' => ProductSelectionReference::class, 'product-tailoring' => ProductTailoringReference::class, 'product-type' => ProductTypeReference::class, 'quote' => QuoteReference::class, 'quote-request' => QuoteRequestReference::class, 'recurrence-policy' => RecurrencePolicyReference::class, 'recurring-order' => RecurringOrderReference::class, 'reservation' => ReservationReference::class, 'review' => ReviewReference::class, 'shipping-method' => ShippingMethodReference::class, 'shopping-list' => ShoppingListReference::class, 'staged-quote' => StagedQuoteReference::class, 'standalone-price' => StandalonePriceReference::class, 'state' => StateReference::class, 'store' => StoreReference::class, 'tax-category' => TaxCategoryReference::class, 'type' => TypeReference::class, 'variant' => VariantReference::class, 'zone' => ZoneReference::class])]
    public AssociateRoleReference|AttributeGroupReference|BusinessUnitReference|CartDiscountReference|CartReference|CategoryReference|ChannelReference|CustomObjectReference|CustomerEmailTokenReference|CustomerGroupReference|CustomerPasswordTokenReference|CustomerReference|DirectDiscountReference|DiscountCodeReference|DiscountGroupReference|ExtensionReference|InventoryEntryReference|OrderEditReference|OrderReference|PaymentMethodReference|PaymentReference|ProductDiscountReference|ProductReference|ProductSelectionReference|ProductTailoringReference|ProductTypeReference|QuoteReference|QuoteRequestReference|RecurrencePolicyReference|RecurringOrderReference|ReservationReference|ReviewReference|ShippingMethodReference|ShoppingListReference|StagedQuoteReference|StandalonePriceReference|StateReference|StoreReference|TaxCategoryReference|TypeReference|VariantReference|ZoneReference $target;
}
