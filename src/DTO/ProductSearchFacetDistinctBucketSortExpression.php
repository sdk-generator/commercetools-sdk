<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\{OrderSearchSortOrder, ProductSearchFacetDistinctBucketSortBy};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetDistinctBucketSortExpression extends DTO
{
    #[Required]
    public ProductSearchFacetDistinctBucketSortBy $by;

    #[Required]
    public OrderSearchSortOrder $order;
}
