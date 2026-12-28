<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Collections\ProductDiscount\References;
use \CommercetoolsSDK\DTOs\ProductDiscountValue\Option3;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ProductDiscount extends DTO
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

    public LocalizedString $description;

    #[Required]
    public bool $isActive;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public string $predicate;

    #[Required]
    public References $references;

    #[Required]
    public string $sortOrder;

    public string $validFrom;

    public string $validUntil;

    #[Discriminator('type', ['absolute' => ProductDiscountValueAbsolute::class, 'external' => Option3::class, 'relative' => ProductDiscountValueRelative::class]), Required]
    public ProductDiscountValueAbsolute|ProductDiscountValueRelative|Option3 $value;
}
