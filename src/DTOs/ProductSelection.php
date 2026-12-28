<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\{ProductSelectionMode, ProductSelectionTypeEnum};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProductSelection extends DTO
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

    public CustomFields $custom;

    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public ProductSelectionMode $mode;

    #[Required]
    public LocalizedString $name;

    #[Required, Format('int32')]
    public int $productCount;

    public ProductSelectionTypeEnum $type;
}
