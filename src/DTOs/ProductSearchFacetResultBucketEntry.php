<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetResultBucketEntry extends DTO
{
    #[Required, Format('int32')]
    public int $count;

    #[Required]
    public string $key;
}
