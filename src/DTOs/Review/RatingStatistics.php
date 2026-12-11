<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review;

final class RatingStatistics extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'averageRating',
        'count',
        'highestRating',
        'lowestRating',
        'ratingsDistribution',
    ];

    protected const array VALIDATION = [
        'count' => [
            'minimum' => 0,
        ],
        'highestRating' => [
            'minimum' => -100,
            'maximum' => 100,
            'format' => 'int32',
        ],
        'lowestRating' => [
            'minimum' => -100,
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    /**
     * Average rating of one target
     * This number is rounded with 5 decimals.
     */
    public float $averageRating;
    /**
     * Number of ratings taken into account
     * Format: int64
     */
    public int $count {
        set {
            $this->assigning('count', $value);
            $this->count = $value;
        }
    }
    /**
     * Highest rating of one target
     * Format: int32
     */
    public int $highestRating {
        set {
            $this->assigning('highestRating', $value);
            $this->highestRating = $value;
        }
    }
    /**
     * Lowest rating of one target
     * Format: int32
     */
    public int $lowestRating {
        set {
            $this->assigning('lowestRating', $value);
            $this->lowestRating = $value;
        }
    }
    /**
     * Full distribution of the ratings.
     * The keys are the different ratings and the values are the count of reviews having this rating.
     * Only the used ratings appear in this object.
     */
    public \stdClass $ratingsDistribution;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'averageRating' => is_float($value) ? $this->averageRating = $value : parent::assignMember($name, $value),
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            'highestRating' => is_int($value) ? $this->highestRating = $value : parent::assignMember($name, $value),
            'lowestRating' => is_int($value) ? $this->lowestRating = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
