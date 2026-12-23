<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductTailoringWarnings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoring extends DTO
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

    #[Required]
    public ProductTailoringData $current;

    #[Required]
    public bool $hasStagedChanges;

    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public ProductReference $product;

    #[Required]
    public bool $published;

    #[Required]
    public ProductTailoringData $staged;

    #[Required]
    public StoreKeyReference $store;

    public ProductTailoringWarnings $warnings;
}
