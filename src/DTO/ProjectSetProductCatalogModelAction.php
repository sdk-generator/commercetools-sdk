<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\ProductCatalogModel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectSetProductCatalogModelAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ProductCatalogModel $productCatalogModel;
}
