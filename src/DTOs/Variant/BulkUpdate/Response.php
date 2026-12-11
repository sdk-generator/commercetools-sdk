<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant\BulkUpdate;

/**
 * The response body for a bulk update of Variants. Contains the individual result for each Variant in the request.
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'failureCount',
        'results',
        'successCount',
    ];

    protected const array VALIDATION = [
        'failureCount' => [
            'format' => 'int32',
        ],
        'successCount' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Number of Variants that failed to update.
     * Format: int32
     */
    public int $failureCount {
        set {
            $this->assigning('failureCount', $value);
            $this->failureCount = $value;
        }
    }
    /**
     * Results for each Variant in the request, in the same order as the `items` in the request body.
     */
    public \CommercetoolsSDK\Collections\Variant\BulkUpdateResultArray $results;
    /**
     * Number of Variants that were successfully updated.
     * Format: int32
     */
    public int $successCount {
        set {
            $this->assigning('successCount', $value);
            $this->successCount = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'failureCount' => is_int($value) ? $this->failureCount = $value : parent::assignMember($name, $value),
            'successCount' => is_int($value) ? $this->successCount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
