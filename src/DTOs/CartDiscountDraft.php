<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{CartDiscountDraftStores, LocalizedString};
use \CommercetoolsSDK\DTOs\CartDiscountTarget\{Option6, Option7};
use \CommercetoolsSDK\DTOs\RecurringOrderScopeDraft\{Option2, Option3, Option4};
use \CommercetoolsSDK\Enums\CartDiscountDraftStackingMode;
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

    #[Discriminator('type', ['AnyOrder' => Option2::class, 'ApplicableRecurrencePolicies' => ApplicableRecurrencePoliciesDraft::class, 'NonRecurringOrdersOnly' => Option3::class, 'RecurringOrdersOnly' => Option4::class])]
    public ApplicableRecurrencePoliciesDraft|Option2|Option3|Option4 $recurringOrderScope;

    public bool $requiresDiscountCode;

    public string $sortOrder;

    public CartDiscountDraftStackingMode $stackingMode;

    #[Items(max: 500)]
    public CartDiscountDraftStores $stores;

    #[Discriminator('type', ['customLineItems' => CartDiscountCustomLineItemsTarget::class, 'lineItems' => CartDiscountLineItemsTarget::class, 'multiBuyCustomLineItems' => MultiBuyCustomLineItemsTarget::class, 'multiBuyLineItems' => MultiBuyLineItemsTarget::class, 'pattern' => CartDiscountPatternTarget::class, 'shipping' => Option6::class, 'totalPrice' => Option7::class])]
    public CartDiscountCustomLineItemsTarget|CartDiscountLineItemsTarget|CartDiscountPatternTarget|MultiBuyCustomLineItemsTarget|MultiBuyLineItemsTarget|Option6|Option7 $target;

    public string $validFrom;

    public string $validUntil;

    #[Discriminator('type', ['absolute' => CartDiscountValueAbsoluteDraft::class, 'fixed' => CartDiscountValueFixedDraft::class, 'giftLineItem' => CartDiscountValueGiftLineItemDraft::class, 'relative' => CartDiscountValueRelativeDraft::class]), Required]
    public CartDiscountValueAbsoluteDraft|CartDiscountValueFixedDraft|CartDiscountValueGiftLineItemDraft|CartDiscountValueRelativeDraft $value;
}
