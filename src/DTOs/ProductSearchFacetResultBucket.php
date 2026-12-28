<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductSearchFacetResultBucketEntryArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetResultBucket extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public ProductSearchFacetResultBucketEntryArray $buckets;
}
