<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{ProductPagedSearchResponseFacets, ProductPagedSearchResponseResults};
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ProductPagedSearchResponse extends DTO
{
    #[Required]
    public ProductPagedSearchResponseFacets $facets;

    #[Required, Format('int32'), Range(min: 0, max: 100)]
    public int $limit;

    #[Required, Format('int32'), Range(min: 0, max: 10000)]
    public int $offset;

    #[Required]
    public ProductPagedSearchResponseResults $results;

    #[Required, Range(min: 0)]
    public int $total;
}
