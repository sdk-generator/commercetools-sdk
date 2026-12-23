<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductWarnings;
use \CommercetoolsSDK\Enums\PriceMode2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Product extends DTO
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

    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public ProductCatalogData $masterData;

    public PriceMode2 $priceMode;

    #[Required]
    public ProductTypeReference $productType;

    public ReviewRatingStatistics $reviewRatingStatistics;

    public StateReference $state;

    public TaxCategoryReference $taxCategory;

    public ProductWarnings $warnings;
}
