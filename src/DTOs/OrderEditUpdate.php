<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderEditUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderEditUpdate extends DTO
{
    #[Required]
    public OrderEditUpdateActions $actions;

    public bool $dryRun;

    #[Required]
    public int $version;
}
