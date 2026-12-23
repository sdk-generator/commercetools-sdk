<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\ProductSearchFacetRangesValueRanges;
use \CommercetoolsSDK\Enums\{ProductSearchFacetRangesValueLevel, ProductSearchFacetRangesValueScope, SearchFieldType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetRangesValue extends DTO
{
    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public stdClass $filter;

    public string $language;

    public ProductSearchFacetRangesValueLevel $level;

    #[Required]
    public string $name;

    #[Required]
    public ProductSearchFacetRangesValueRanges $ranges;

    public ProductSearchFacetRangesValueScope $scope;
}
