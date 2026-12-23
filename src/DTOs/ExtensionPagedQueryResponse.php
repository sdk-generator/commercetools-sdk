<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ExtensionPagedQueryResponseResults;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionPagedQueryResponse extends DTO
{
    #[Required]
    public int $count;

    #[Required, Range(min: 0, max: 500)]
    public int $limit;

    #[Required, Range(max: 10000)]
    public int $offset;

    #[Required]
    public ExtensionPagedQueryResponseResults $results;

    public int $total;
}
