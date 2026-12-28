<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\ProductSearchFacetRangesFacetRangeArray;
use \CommercetoolsSDK\Enums\{ProductSearchFacetCountValueLevel, ProductSearchFacetCountValueScope, SearchFieldType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetRangesValue extends DTO
{
    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public stdClass $filter;

    public string $language;

    public ProductSearchFacetCountValueLevel $level;

    #[Required]
    public string $name;

    #[Required]
    public ProductSearchFacetRangesFacetRangeArray $ranges;

    public ProductSearchFacetCountValueScope $scope;
}
