<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\OrderSearchSortingArray;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class OrderSearchRequest extends DTO
{
    #[Format('int32'), Range(min: 0, max: 100)]
    public int $limit;

    #[Format('int32'), Range(min: 0, max: 10000)]
    public int $offset;

    #[Required]
    public stdClass $query;

    public OrderSearchSortingArray $sort;
}
