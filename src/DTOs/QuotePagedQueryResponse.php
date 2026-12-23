<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\QuotePagedQueryResponseResults;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class QuotePagedQueryResponse extends DTO
{
    #[Required]
    public int $count;

    #[Required, Range(min: 0, max: 500)]
    public int $limit;

    #[Required, Range(max: 10000)]
    public int $offset;

    #[Required]
    public QuotePagedQueryResponseResults $results;

    public int $total;
}
