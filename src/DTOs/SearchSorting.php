<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Enums\{SearchFieldType, SearchSortMode, SearchSortOrder};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchSorting extends DTO
{
    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public stdClass $filter;

    public string $language;

    public SearchSortMode $mode;

    #[Required]
    public SearchSortOrder $order;
}
