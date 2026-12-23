<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\DTOs\ProductDiscountValueDraft\Option3;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ProductDiscountDraft extends DTO
{
    public LocalizedString $description;

    #[Required]
    public bool $isActive;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public string $predicate;

    #[Required]
    public string $sortOrder;

    public string $validFrom;

    public string $validUntil;

    #[Discriminator('type', ['absolute' => ProductDiscountValueAbsoluteDraft::class, 'external' => Option3::class, 'relative' => ProductDiscountValueRelativeDraft::class]), Required]
    public ProductDiscountValueAbsoluteDraft|ProductDiscountValueRelativeDraft|Option3 $value;
}
