<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StoreSetProductSelectionsActionProductSelections;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class StoreSetProductSelectionsAction extends DTO
{
    #[Required]
    public string $action;

    #[Items(max: 100)]
    public StoreSetProductSelectionsActionProductSelections $productSelections;
}
