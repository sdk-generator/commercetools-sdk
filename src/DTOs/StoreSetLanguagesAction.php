<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreSetLanguagesAction extends DTO
{
    #[Required]
    public string $action;

    public Strings $languages;
}
