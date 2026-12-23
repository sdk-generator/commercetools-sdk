<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\TaxCategoryUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TaxCategoryUpdate extends DTO
{
    #[Required]
    public TaxCategoryUpdateActions $actions;

    #[Required]
    public int $version;
}
