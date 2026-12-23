<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Enums\{Level2, Scope};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetCountValue extends DTO
{
    public stdClass $filter;

    public Level2 $level;

    #[Required]
    public string $name;

    public Scope $scope;
}
