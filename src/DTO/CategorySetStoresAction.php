<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\CategorySetStoresActionStores;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CategorySetStoresAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public CategorySetStoresActionStores $stores;
}
