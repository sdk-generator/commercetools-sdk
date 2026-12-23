<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantWarnings;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Variant extends DTO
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
    public VariantData $current;

    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public ProductReference $product;

    #[Required]
    public bool $published;

    public VariantData $staged;

    #[Required, Format('int32')]
    public int $variantId;

    public VariantWarnings $warnings;
}
