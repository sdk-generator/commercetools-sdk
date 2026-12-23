<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\{ProductSearchRequestFacets, ProductSearchRequestSort};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class ProductSearchRequest extends DTO
{
    public ProductSearchRequestFacets $facets;

    #[Format('int32'), Range(min: 0, max: 100)]
    public int $limit;

    public bool $markMatchingVariants;

    #[Format('int32'), Range(min: 0, max: 10000)]
    public int $offset;

    public stdClass $postFilter;

    public ProductSearchProjectionParams $productProjectionParameters;

    public stdClass $query;

    public ProductSearchRequestSort $sort;
}
