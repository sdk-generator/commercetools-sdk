<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ReviewSetRatingAction extends DTO
{
    #[Required]
    public string $action;

    #[Format('int32'), Range(min: -100, max: 100)]
    public int $rating;
}
