<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ExtensionResourceIdentifierArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionSetDependenciesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Length(max: 5)]
    public ExtensionResourceIdentifierArray $dependencies;
}
