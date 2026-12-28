<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StandalonePriceArray;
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
    public StandalonePriceArray $results;

    public int $total;
}
