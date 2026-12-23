<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ProductSearchFacetRangesFacetRange extends DTO
{
    public mixed $from;

    public string $key;

    public mixed $to;
}
