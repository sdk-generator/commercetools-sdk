<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\BaseResourceArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class PagedQueryResponse extends DTO
{
    #[Required]
    public int $count;

    #[Required, Range(min: 0, max: 500)]
    public int $limit;

    public stdClass $meta;

    #[Required, Range(min: 0, max: 10000)]
    public int $offset;

    #[Required]
    public BaseResourceArray $results;

    public int $total;
}
