<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeGroupArray;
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
    public AttributeGroupArray $results;

    public int $total;
}
