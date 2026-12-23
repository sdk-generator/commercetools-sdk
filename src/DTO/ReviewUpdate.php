<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\ReviewUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReviewUpdate extends DTO
{
    #[Required]
    public ReviewUpdateActions $actions;

    #[Required]
    public int $version;
}
