<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StandalonePricePagedQueryResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StandalonePricePagedQueryResponse extends DTO
{
    #[Required]
    public int $count;

    #[Required]
    public int $limit;

    #[Required]
    public int $offset;

    #[Required]
    public StandalonePricePagedQueryResponseResults $results;

    public int $total;
}
