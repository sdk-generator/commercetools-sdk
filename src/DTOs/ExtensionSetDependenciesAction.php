<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ExtensionSetDependenciesActionDependencies;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionSetDependenciesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Items(max: 5)]
    public ExtensionSetDependenciesActionDependencies $dependencies;
}
