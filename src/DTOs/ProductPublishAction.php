<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ProductPublishScope;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductPublishAction extends DTO
{
    #[Required]
    public string $action;

    public ProductPublishScope $scope;
}
