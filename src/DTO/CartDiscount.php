<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\{CartDiscountReferences, CartDiscountStores, LocalizedString};
use \CommercetoolsSDK\Enums\StackingMode;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CartDiscount extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required]
    public string $cartPredicate;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public LocalizedString $description;

    public DiscountGroupReference $discountGroup;

    #[Required]
    public bool $isActive;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public LocalizedString $name;

    #[Discriminator('type', ['AnyOrder' => AnyOrder::class, 'ApplicableRecurrencePolicies' => ApplicableRecurrencePolicies::class, 'NonRecurringOrdersOnly' => NonRecurringOrdersOnly::class, 'RecurringOrdersOnly' => RecurringOrdersOnly::class]), Required]
    public ApplicableRecurrencePolicies|AnyOrder|NonRecurringOrdersOnly|RecurringOrdersOnly $recurringOrderScope;

    #[Required]
    public CartDiscountReferences $references;

    #[Required]
    public bool $requiresDiscountCode;

    #[Required]
    public string $sortOrder;

    #[Required]
    public StackingMode $stackingMode;

    #[Required, Items(max: 500)]
    public CartDiscountStores $stores;

    #[Discriminator('type', ['customLineItems' => CartDiscountCustomLineItemsTarget::class, 'lineItems' => CartDiscountLineItemsTarget::class, 'multiBuyCustomLineItems' => MultiBuyCustomLineItemsTarget::class, 'multiBuyLineItems' => MultiBuyLineItemsTarget::class, 'pattern' => CartDiscountPatternTarget::class, 'shipping' => CartDiscountShippingCostTarget::class, 'totalPrice' => CartDiscountTotalPriceTarget::class])]
    public CartDiscountCustomLineItemsTarget|CartDiscountLineItemsTarget|CartDiscountPatternTarget|MultiBuyCustomLineItemsTarget|MultiBuyLineItemsTarget|CartDiscountShippingCostTarget|CartDiscountTotalPriceTarget $target;

    public string $validFrom;

    public string $validUntil;

    #[Discriminator('type', ['absolute' => CartDiscountValueAbsolute::class, 'fixed' => CartDiscountValueFixed::class, 'giftLineItem' => CartDiscountValueGiftLineItem::class, 'relative' => CartDiscountValueRelative::class]), Required]
    public CartDiscountValueAbsolute|CartDiscountValueFixed|CartDiscountValueGiftLineItem|CartDiscountValueRelative $value;
}
