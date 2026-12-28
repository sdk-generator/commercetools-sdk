<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingMethodArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class ShippingMethodPagedQueryResponse extends DTO
{
    #[Required]
    public int $count;

    #[Range(min: 0, max: 500)]
    public int $limit;

    #[Range(max: 10000)]
    public int $offset;

    #[Required]
    public ShippingMethodArray $results;

    public int $total;
}
