<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\{CartDiscountDraftStores, LocalizedString};
use \CommercetoolsSDK\Enums\StackingMode;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CartDiscountDraft extends DTO
{
    #[Required]
    public string $cartPredicate;

    public CustomFieldsDraft $custom;

    public LocalizedString $description;

    public DiscountGroupResourceIdentifier $discountGroup;

    public bool $isActive;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    #[Discriminator('type', ['AnyOrder' => AnyOrderDraft::class, 'ApplicableRecurrencePolicies' => ApplicableRecurrencePoliciesDraft::class, 'NonRecurringOrdersOnly' => NonRecurringOrdersOnlyDraft::class, 'RecurringOrdersOnly' => RecurringOrdersOnlyDraft::class])]
    public ApplicableRecurrencePoliciesDraft|AnyOrderDraft|NonRecurringOrdersOnlyDraft|RecurringOrdersOnlyDraft $recurringOrderScope;

    public bool $requiresDiscountCode;

    public string $sortOrder;

    public StackingMode $stackingMode;

    #[Items(max: 500)]
    public CartDiscountDraftStores $stores;

    #[Discriminator('type', ['customLineItems' => CartDiscountCustomLineItemsTarget::class, 'lineItems' => CartDiscountLineItemsTarget::class, 'multiBuyCustomLineItems' => MultiBuyCustomLineItemsTarget::class, 'multiBuyLineItems' => MultiBuyLineItemsTarget::class, 'pattern' => CartDiscountPatternTarget::class, 'shipping' => CartDiscountShippingCostTarget::class, 'totalPrice' => CartDiscountTotalPriceTarget::class])]
    public CartDiscountCustomLineItemsTarget|CartDiscountLineItemsTarget|CartDiscountPatternTarget|MultiBuyCustomLineItemsTarget|MultiBuyLineItemsTarget|CartDiscountShippingCostTarget|CartDiscountTotalPriceTarget $target;

    public string $validFrom;

    public string $validUntil;

    #[Discriminator('type', ['absolute' => CartDiscountValueAbsoluteDraft::class, 'fixed' => CartDiscountValueFixedDraft::class, 'giftLineItem' => CartDiscountValueGiftLineItemDraft::class, 'relative' => CartDiscountValueRelativeDraft::class]), Required]
    public CartDiscountValueAbsoluteDraft|CartDiscountValueFixedDraft|CartDiscountValueGiftLineItemDraft|CartDiscountValueRelativeDraft $value;
}
