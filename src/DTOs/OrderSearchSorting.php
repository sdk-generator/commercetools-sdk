<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Enums\{OrderSearchSortMode, OrderSearchSortOrder};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchSorting extends DTO
{
    #[Required]
    public string $field;

    public stdClass $filter;

    public string $language;

    public OrderSearchSortMode $mode;

    public OrderSearchSortOrder $order;
}
