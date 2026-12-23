<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CustomerPagedSearchResponseResults;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class CustomerPagedSearchResponse extends DTO
{
    #[Required, Format('int32'), Range(min: 1, max: 100)]
    public int $limit;

    #[Required, Format('int32'), Range(min: 0, max: 9900)]
    public int $offset;

    #[Required]
    public CustomerPagedSearchResponseResults $results;

    #[Required, Range(min: 0)]
    public int $total;
}
