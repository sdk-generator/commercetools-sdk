<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderPagedSearchResponseHits;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class OrderPagedSearchResponse extends DTO
{
    #[Required]
    public OrderPagedSearchResponseHits $hits;

    #[Range(min: 0, max: 100)]
    public int $limit;

    public int $offset;

    #[Required]
    public int $total;
}
