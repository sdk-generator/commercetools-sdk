<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \stdClass;
use \CommercetoolsSDK\Enums\{OrderSearchSortMode, OrderSearchSortOrder, SearchFieldType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchSorting extends DTO
{
    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public stdClass $filter;

    public string $language;

    public OrderSearchSortMode $mode;

    #[Required]
    public OrderSearchSortOrder $order;
}
