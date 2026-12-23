<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateRolePagedQueryResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRolePagedQueryResponse extends DTO
{
    #[Required]
    public int $count;

    #[Required]
    public int $limit;

    #[Required]
    public int $offset;

    #[Required]
    public AssociateRolePagedQueryResponseResults $results;

    public int $total;
}
