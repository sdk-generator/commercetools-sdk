<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeGroupPagedQueryResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributeGroupPagedQueryResponse extends DTO
{
    #[Required]
    public int $count;

    #[Required]
    public int $limit;

    #[Required]
    public int $offset;

    #[Required]
    public AttributeGroupPagedQueryResponseResults $results;

    public int $total;
}
