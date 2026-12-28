<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionSetExpansionPathsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Length(max: 3)]
    public Strings $expansionPaths;
}
