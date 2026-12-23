<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ReviewRatingStatistics extends DTO
{
    #[Required]
    public float $averageRating;

    #[Required, Range(min: 0)]
    public int $count;

    #[Required, Format('int32'), Range(min: -100, max: 100)]
    public int $highestRating;

    #[Required, Format('int32'), Range(min: -100, max: 100)]
    public int $lowestRating;

    #[Required]
    public stdClass $ratingsDistribution;
}
