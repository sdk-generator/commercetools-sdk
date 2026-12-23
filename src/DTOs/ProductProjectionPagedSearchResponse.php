<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{FacetResults, ProductProjectionPagedSearchResponseResults};
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class ProductProjectionPagedSearchResponse extends DTO
{
    #[Required]
    public int $count;

    public FacetResults $facets;

    #[Required, Range(min: 0, max: 500)]
    public int $limit;

    #[Required, Range(min: 0, max: 10000)]
    public int $offset;

    #[Required]
    public ProductProjectionPagedSearchResponseResults $results;

    public int $total;
}
