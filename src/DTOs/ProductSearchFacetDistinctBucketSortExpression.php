<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{ProductSearchFacetDistinctBucketSortBy, SearchSortOrder};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetDistinctBucketSortExpression extends DTO
{
    #[Required]
    public ProductSearchFacetDistinctBucketSortBy $by;

    #[Required]
    public SearchSortOrder $order;
}
