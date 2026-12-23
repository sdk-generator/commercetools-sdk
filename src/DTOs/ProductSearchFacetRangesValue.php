<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\ProductSearchFacetRangesValueRanges;
use \CommercetoolsSDK\Enums\{Level2, Scope, SearchFieldType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetRangesValue extends DTO
{
    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public stdClass $filter;

    public string $language;

    public Level2 $level;

    #[Required]
    public string $name;

    #[Required]
    public ProductSearchFacetRangesValueRanges $ranges;

    public Scope $scope;
}
