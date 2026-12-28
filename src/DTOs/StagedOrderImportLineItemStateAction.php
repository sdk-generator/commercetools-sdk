<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ItemStateArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderImportLineItemStateAction extends DTO
{
    #[Required]
    public string $action;

    public string $lineItemId;

    public string $lineItemKey;

    #[Required]
    public ItemStateArray $state;
}
