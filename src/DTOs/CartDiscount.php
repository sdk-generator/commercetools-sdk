<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, StoreKeyReferenceArray};
use \CommercetoolsSDK\Collections\CartDiscount\References;
use \CommercetoolsSDK\DTOs\CartDiscountTarget\{Option6, Option7};
use \CommercetoolsSDK\DTOs\RecurringOrderScope\{Option2, Option3, Option4};
use \CommercetoolsSDK\Enums\StackingMode;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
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

    #[Discriminator('type', ['AnyOrder' => Option2::class, 'ApplicableRecurrencePolicies' => ApplicableRecurrencePolicies::class, 'NonRecurringOrdersOnly' => Option3::class, 'RecurringOrdersOnly' => Option4::class]), Required]
    public ApplicableRecurrencePolicies|Option2|Option3|Option4 $recurringOrderScope;

    #[Required]
    public References $references;

    #[Required]
    public bool $requiresDiscountCode;

    #[Required]
    public string $sortOrder;

    #[Required]
    public StackingMode $stackingMode;

    #[Required, Length(max: 500)]
    public StoreKeyReferenceArray $stores;

    #[Discriminator('type', ['customLineItems' => CartDiscountCustomLineItemsTarget::class, 'lineItems' => CartDiscountLineItemsTarget::class, 'multiBuyCustomLineItems' => MultiBuyCustomLineItemsTarget::class, 'multiBuyLineItems' => MultiBuyLineItemsTarget::class, 'pattern' => CartDiscountPatternTarget::class, 'shipping' => Option6::class, 'totalPrice' => Option7::class])]
    public CartDiscountCustomLineItemsTarget|CartDiscountLineItemsTarget|CartDiscountPatternTarget|MultiBuyCustomLineItemsTarget|MultiBuyLineItemsTarget|Option6|Option7 $target;

    public string $validFrom;

    public string $validUntil;

    #[Discriminator('type', ['absolute' => CartDiscountValueAbsolute::class, 'fixed' => CartDiscountValueFixed::class, 'giftLineItem' => CartDiscountValueGiftLineItem::class, 'relative' => CartDiscountValueRelative::class]), Required]
    public CartDiscountValueAbsolute|CartDiscountValueFixed|CartDiscountValueGiftLineItem|CartDiscountValueRelative $value;
}
