<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\CategorySetStoresWithDescendantsActionStores;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CategorySetStoresWithDescendantsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public CategorySetStoresWithDescendantsActionStores $stores;
}
